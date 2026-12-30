<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamRequest;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Auth::user()->ownedTeams()->get();
        return view('teams.index', [
            'teams' => $teams
        ]);
    }

  

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamRequest $request)
    {      
       
        $user = Auth::user();

       DB::transaction(function() use ($user, $request){
             $team = $user->ownedTeams()->create( $request->safe()->all());
            $team->users()->attach($user->id , [
            'role' => 'owner'
        ]);
       });
       
         return redirect()
        ->route('teams.index')
        ->with('success', 'Team created successfully!');
        

    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        // Only team members can access this workspace.
        
       // Gate::authorize('view', $team);
        $team->load(['owner', 'users']);

        return view('teams.show', compact('team'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        //
    }
}
