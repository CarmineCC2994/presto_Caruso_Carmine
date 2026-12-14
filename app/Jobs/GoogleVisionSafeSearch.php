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

class GoogleVisionSafeSearch implements ShouldQueue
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

        $feature = (new Feature())->setType(Type::SAFE_SEARCH_DETECTION);

        $request = (new AnnotateImageRequest())
            ->setImage($googleImage)
            ->setFeatures([$feature]);

        $batchRequest = (new BatchAnnotateImagesRequest())
            ->setRequests([$request]);

        $responseBatch = $imageAnnotatorClient->batchAnnotateImages($batchRequest);
        $responses = $responseBatch->getResponses();
        $response = $responses[0] ?? null;

        if ($response) {
            $safeSearchAnnotation = $response->getSafeSearchAnnotation();

            if ($safeSearchAnnotation) {
                $adult = $safeSearchAnnotation->getAdult();
                $spoof = $safeSearchAnnotation->getSpoof();
                $medical = $safeSearchAnnotation->getMedical();
                $violence = $safeSearchAnnotation->getViolence();
                $racy = $safeSearchAnnotation->getRacy();

                $likelihoodName = [
                    'text-secondary bi bi-circle-fill',
                    'text-success bi bi-check-circle-fill',
                    'text-warning bi bi-exclamation-circle-fill',
                    'text-warning bi bi-exclamation-circle-fill',
                    'text-danger bi bi-dash-circle-fill',
                ];

                $i->adult = $likelihoodName[$adult];
                $i->spoof = $likelihoodName[$spoof];
                $i->medical = $likelihoodName[$medical];
                $i->violence = $likelihoodName[$violence];
                $i->racy = $likelihoodName[$racy];
                $i->save();
            }
        }

        $imageAnnotatorClient->close();
    }
}