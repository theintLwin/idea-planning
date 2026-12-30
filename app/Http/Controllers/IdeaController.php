<?php

namespace App\Http\Controllers;

use App\Actions\CreateIdea;
use App\Actions\UpdateIdea;
use App\Enums\IdeaStatus;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Models\Idea;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Factory|View
    {
        $user = Auth::user();
        $status = $request->status;
        if (! in_array($status, IdeaStatus::values())) {
            $status = null;
        }

        $ideas = $user->ideas()
            ->latest()
            ->when($status, fn ($query, $status) => $query->where('status', $status))
            ->paginate(6);

        return view('ideas.index', [
            'ideas' => $ideas,
            'statusCount' => Idea::statusCount($user),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIdeaRequest $request, CreateIdea $action)
    {
        $action->handle($request->safe()->all());

        return redirect()
            ->route('ideas.index')
            ->with('success', 'You have created the new idea.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea): Factory|View
    {
        Gate::authorize('workWith', $idea);

        return view('ideas.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIdeaRequest $request, Idea $idea, UpdateIdea $action)
    {

        Gate::authorize('workWith', $idea);

        // dd($request->safe()->all());
        $action->handle($request->safe()->all(), $idea);

        return redirect()->route('ideas.show', $idea)->with('success', 'The idea is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        // first you need authorize to delete the idea
        Gate::authorize('workWith', $idea);
        $idea->delete();

        return to_route('ideas.index')->with('success', 'The post is deleted');
    }
}
