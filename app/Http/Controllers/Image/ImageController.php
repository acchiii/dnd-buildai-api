<?php

namespace App\Http\Controllers\Image;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImageController extends Controller
{
    public function storeImage(Request $request){

    $path = '';
    try{

    $validated = $request->validate([
        'path' => 'required|string',
        'user_id' => 'required|integer|exists:users,user_id',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240'
    ]);

    $path = $validated['image']->store($validated['path'] . '/' . $validated['user_id'],'local');

       return response()->json([
            'status'=> 200,
            'message'=> 'Image saved to path ' . $path,
            'data'=> [
                'path' => $path
            ]

        ]);
  } catch (Throwable $err){
             return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }
    
    }
    public function deleteImage(Request $request){

    $path = '';

    try{

    $validated = $request->validate([
        'path' => 'required|string',
        
    ]);

    $path = $validated['path'] ;

    if(!Storage::disk('local')->exists($path)){
        return response()->json([
        'status' => 404,
        'message' => 'Not exist: '. $path, 
        'data' => []
         ]);
    }
    Storage::disk('local')->delete($path);


     return response()->json([
            'status'=> 200,
            'message'=> 'Image in path: ' . $path . ' is deleted.',
            'data'=> []

        ]);
  } catch (Throwable $err){
    return response()->json([
        'status' => 404,
        'message' =>$err->getMessage(), 
        'data' => []
         ]);
        }

    }
    public function loadImage(Request $request){

    $path = '';

    try{

    $validated = $request->validate([
        'path'=> 'required|string'
    ]);

    $path = $validated['path'];

    if(!Storage::disk('local')->exists($path)){
        return response()->json([
        'status' => 404,
        'message' => 'Not exist: '. $path, 
        'data' => []
         ]);
    }
   $data = Storage::disk('local')->get($path);



     return response()->json([
            'status'=> 200,
            'message'=> 'Image in path: ' . $path . ' is deleted.',
            'data'=> [
                'data' => ''
                // 'data' => $data
            ]

        ]);
    //  return response()->json([
    //         'status'=> 200,
    //         'message'=> 'Image in path: ' . $path . ' is deleted.',
    //         'data'=> [
    //             'data' => $data
    //         ]

    //     ]);
  } catch (Throwable $err){
    return response()->json([
        'status' => 404,
        'message' =>$err->getMessage() . $path, 
        'data' => []
         ]);
        }

    }

    public function base64Image(Request $request){


    $path = '';
try{
     $validated = $request->validate([
        'path'=> 'required|string'
    ]);

    $path = $validated['path'];

    if(!Storage::disk('local')->exists($path)){
        return response()->json([
        'status' => 404,
        'message' => 'Not exist: '. $path, 
        'data' => []
         ]);
    }
   
    $imageBytes = Storage::disk('local')->get($path);

// $mimeType = Storage::disk('local')->mimeType($imagePath);

$data = base64_encode($imageBytes);



     return response()->json([
            'status'=> 200,
            'message'=> 'OK',
            'data'=> [
                'base64' => $data
            ]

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
