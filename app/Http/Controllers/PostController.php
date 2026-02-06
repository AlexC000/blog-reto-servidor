<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {

        try {
            // Crea y ejecuta la consulta a la BD paginados de 5 en 5.
            $posts = Post::orderBy('fecha', 'desc')->paginate(5);

            return response()->json([// Si la consulta se ejecuta correctamente.
                'estado' => 'Ok',
                'datos'  => $posts,
                'links'  => $posts->links()// Agrega los enlaces de paginación.
            ], 200);
        } catch (\Exception $e) {
            return response()->json([// Si no.
                'estado' => 'No Ok',
                'datos'  => []
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id); // Busca el post con el id indicado.

        if($post != null){// Si lo encuentra.

            return response([
                'estado'=>'Ok', 
                'datos'=>$post
            ], 200);

        }else{// Si no.

            return response([
                'estado'=>'No Ok',
                'datos'=>[]
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request,  $id)
    {
        $post = Post::find($id);

        if($post != null){// Si lo encuentra.
            
            // Rellena el post con los datos del request, pero solo con los campos que se pueden rellenar (fillable).
            $post->fill($request->only($post->getFillable()));

            $post->save();

            return response([
                'estado'=>'Ok', 
                'datos'=>$post
            ], 200);

        }else{// Si no lo encuentra.

            return response()->json([
                'estado'=>'No Ok', 
                'datos'=>[]// Devuelve un array vacio.
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);

        if($post != null){// Si lo encuentra.

            $post->delete();

            return response()->json([
                'estado'=>'Ok',
                'datos'  => []
            ], 200);

        }else{// Si no lo encuentra.

            return response()->json([
                'estado'=>'No Ok',
                'datos'  => []
            ], 404);
        }
    }
}
