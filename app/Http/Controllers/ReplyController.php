<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplyRequest;
use App\Http\Requests\UpdateReplyRequest;
use App\Models\Reply;
use App\Models\Topic;
use App\Http\Resources\ReplyResource;

class ReplyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Reply::all();

        return response()->json([
        'message' => 'Donnée retourné avec succès',
        'data' => ReplyResource::collection($data),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReplyRequest $request)
    {
        $validated = $request->validated();
        //dd($validated);

        //dd($request);
        $topic_id = $request->topic_id;
        $user_id = $request->user_id;
        Reply::create([
        ...$validated,
        'topic_id' => $topic_id,
        'user_id' => $user_id,
    
        ]);

        return response()->json([
        'message' => 'Commentaire posté avec succès',

        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Reply $reply)
    {
        return response()->json([
        'message' => 'Commentaire retourné avec succès',
        'data' => new ReplyResource($reply),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReplyRequest $request, Reply $reply)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reply $reply)
    {
        $reply->delete();
        return response()->json([
        'message' => 'Commentaire supprimé avec succès'
        ],200);
    }
}
