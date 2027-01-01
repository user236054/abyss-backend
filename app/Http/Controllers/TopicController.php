<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTopicRequest;
use App\Http\Requests\UpdateTopicRequest;
use App\Models\Topic;
use App\Http\Resources\TopicResource;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Topic::with(['user.profil'])->latest()->get();
        return response()->json([
        'message' => 'Donnée retourné avec succès',
        'data' => TopicResource::collection($data),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTopicRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = $validated['is_anonym']
            ? null
            : $request->user()->id;

        Topic::create($validated);
        return response()->json([
        'message' => 'Topic crée avec succès',
        
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Topic $topic)
    {
    $topic->load('user.profil');
    $topic->increment('watch_topic');
    //dd($topic);
    
    
   // foreach($watch_topic as $watch_topic) {
    //$watch_topic += 1;
    //return $watch_topic;
   // }
        return response()->json([
        'message' => 'Topic retourné avec succès',
        'data' => new TopicResource($topic),
        'watch_topic' => $topic,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTopicRequest $request, Topic $topic)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Topic $topic)
    {
    $topic->delete();

    return response()->json([
        'message' => 'Topic supprimé avec succès',
        'topic' => $topic,
        ]);
        
    }
}
