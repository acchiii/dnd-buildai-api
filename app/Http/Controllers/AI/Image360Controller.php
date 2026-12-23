<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Image\ImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
// use Str;
use  Illuminate\Support\Str;
use Throwable;

class Image360Controller extends Controller
{
    public function generateImage(Request $request){

        
        $validated = $request->validate([
            'image'=> 'required|mimes:png,jpeg,jpeg,webp|max:10240',
            'prompt'=> 'required|string'
            ]);
try{


    $image = $request->file('image');
    $imageBase64 = base64_encode(
        file_get_contents($image->getRealPath())
    );
      $mimeType = $image->getMimeType();

     $apiKey = config('services.gemini.key');
            $model = config('services.gemini.model');

            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            // Send request to Gemini
            $response = Http::timeout(180)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $validated['prompt'],
                                ],
                                [
                                    'inlineData' => [
                                        'mimeType' => $mimeType,
                                        'data' => $imageBase64,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'responseModalities' => ['IMAGE', 'TEXT'],
                    ],
                ]);

            // Check API errors
            if ($response->failed()) {
                return response()->json([
                    'status' => $response->status(),
                    'message' => 'Gemini API request failed.',
                    'error' => $response->json(),
                ], $response->status());
            }

            // Extract generated image
            $parts = $response->json('candidates.0.content.parts', []);

            $generatedImage = null;
            $generatedMimeType = null;

            foreach ($parts as $part) {
                if (isset($part['inlineData']['data'])) {
                    $generatedImage = $part['inlineData']['data'];
                    $generatedMimeType = $part['inlineData']['mimeType'] ?? 'image/png';
                    break;
                }
            }

            if (!$generatedImage) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Gemini did not return a generated image.',
                    'data' => $response->json(),
                ], 422);
            }

            // Save generated image
            $extension = match ($generatedMimeType) {
                'image/jpeg' => 'jpg',
                'image/webp' => 'webp',
                default => 'png',
            };

            $path = 'generated-images/' . Str::uuid() . '.' . $extension;

            Storage::disk('local')->put(
                $path,
                base64_decode($generatedImage)
            );

            return response()->json([
                'status' => 200,
                'message' => 'Image generated successfully.',
                'data' => [
                    'path' => $path,
                    'base64' => $generatedImage,
                    'mime_type' => $generatedMimeType,
                ],
            ]);

  } catch (Throwable $err){
    return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    

    }
}
