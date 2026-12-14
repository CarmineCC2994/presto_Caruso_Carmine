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

class GoogleVisionLabelImage implements ShouldQueue
{
    use Queueable;

    private int $article_image_id;

    /**
     * Create a new job instance.
     */
    public function __construct(int $article_image_id)
    {
        $this->article_image_id = $article_image_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $i = Image::find($this->article_image_id);
        if (!$i) {
            return;
        }

        $image = file_get_contents(storage_path('app/public/' . $i->path));
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . base_path('google_credential.json'));

        $imageAnnotatorClient = new ImageAnnotatorClient();
        $googleImage = (new VisionImage())->setContent($image);

        $feature = (new Feature())->setType(Type::LABEL_DETECTION);

        $request = (new AnnotateImageRequest())
            ->setImage($googleImage)
            ->setFeatures([$feature]);

        $batchRequest = (new BatchAnnotateImagesRequest())
            ->setRequests([$request]);

        $responseBatch = $imageAnnotatorClient->batchAnnotateImages($batchRequest);
        $responses = $responseBatch->getResponses();
        $response = $responses[0] ?? null;

        if ($response) {
            $labels = $response->getLabelAnnotations();

            if ($labels) {
                $result = [];
                foreach ($labels as $label) {
                    $result[] = $label->getDescription();
                }

                $i->labels = $result;
                $i->save();
            }
        }

        $imageAnnotatorClient->close();
    }
}