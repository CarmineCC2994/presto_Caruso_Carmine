<?php

namespace App\Jobs;

use App\Models\Image;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image as VisionImage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Enums\AlignPosition;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Image as SpatieImage;

class RemoveFaces implements ShouldQueue
{
    use Queueable;

    public int $image_id;

    public function __construct(int $image_id)
    {
        $this->image_id = $image_id;
    }

    public function handle(): void
    {
        $i = Image::find($this->image_id);

        if (!$i) {
            return;
        }

        $srcPath = Storage::disk('public')->path($i->path);

        if (!file_exists($srcPath)) {
            return;
        }

        $credentialsPath = base_path(env('GOOGLE_APPLICATION_CREDENTIALS', 'google_credential.json'));

        if (!file_exists($credentialsPath)) {
            $credentialsPath = env('GOOGLE_APPLICATION_CREDENTIALS');
        }

        if (!$credentialsPath || !file_exists($credentialsPath)) {
            throw new \RuntimeException('File credenziali Google Cloud Vision non trovato: ' . $credentialsPath);
        }

        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

        $imageContent = file_get_contents($srcPath);

        $image = (new VisionImage())->setContent($imageContent);
        $feature = (new Feature())->setType(Type::FACE_DETECTION);

        $request = (new AnnotateImageRequest())
            ->setImage($image)
            ->setFeatures([$feature]);

        $batchRequest = (new BatchAnnotateImagesRequest())
            ->setRequests([$request]);

        $imageAnnotator = new ImageAnnotatorClient([
            'credentials' => $credentialsPath,
        ]);

        try {
            $response = $imageAnnotator->batchAnnotateImages($batchRequest);
            $responses = $response->getResponses();

            if (empty($responses)) {
                return;
            }

            $faces = $responses[0]->getFaceAnnotations();

            if (empty($faces)) {
                return;
            }

            $censorshipImagePath = resource_path('img/smile.png');

            if (!file_exists($censorshipImagePath)) {
                return;
            }

            foreach ($faces as $face) {
                $vertices = $face->getBoundingPoly()?->getVertices() ?? [];

                if (count($vertices) < 3) {
                    continue;
                }

                $bounds = [];

                foreach ($vertices as $vertex) {
                    $bounds[] = [
                        'x' => $vertex->getX() ?? 0,
                        'y' => $vertex->getY() ?? 0,
                    ];
                }

                $xs = array_column($bounds, 'x');
                $ys = array_column($bounds, 'y');

                $minX = min($xs);
                $maxX = max($xs);
                $minY = min($ys);
                $maxY = max($ys);

                $w = max(1, $maxX - $minX);
                $h = max(1, $maxY - $minY);

                $img = SpatieImage::load($srcPath, ImageDriver::Gd);

                $img->watermark(
                    $censorshipImagePath,
                    AlignPosition::TopLeft,
                    paddingX: $minX,
                    paddingY: $minY,
                    width: $w,
                    height: $h,
                    fit: Fit::Stretch
                );

                $img->save($srcPath);
            }
        } finally {
            $imageAnnotator->close();
        }
    }
}