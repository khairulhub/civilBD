<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\CivilRepresentative;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index($projectId = null) {
        $settings = $this->settings();

        $query = ChatMessage::with(['user', 'civilRepresentative', 'project']);

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        $messages = $query->latest()->get();

        $civilReps = CivilRepresentative::available()->get();

        $project = $projectId ? Project::find($projectId) : null;

        return view('chat.index', compact('settings', 'messages', 'civilReps', 'project'));
    }

    public function send(Request $request) {
        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'project_id' => ['sometimes', 'exists:projects,id'],
            'civil_representative_id' => ['sometimes', 'exists:civil_representatives,id'],
        ]);

        $message = ChatMessage::create([
            'project_id' => $request->project_id,
            'user_id' => Auth::id(),
            'civil_representative_id' => $request->civil_representative_id,
            'message' => $request->message,
            'role' => 'user',
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function getMessages($projectId) {
        $messages = ChatMessage::where('project_id', $projectId)
            ->with(['user', 'civilRepresentative'])
            ->latest()
            ->get();

        return response()->json([
            'messages' => $messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'name' => $msg->user?->name ?? 'Anonymous',
                    'role' => $msg->role,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at->diffForHumans(),
                    'avatar' => $msg->user?->avatar ?? 'C',
                ];
            }),
        ]);
    }

    public function assignCivilRep(Request $request, $projectId) {
        $request->validate([
            'civil_representative_id' => ['required', 'exists:civil_representatives,id'],
        ]);

        $project = Project::findOrFail($projectId);

        // Update or create civil representative assignment
        $project->update([
            'civil_representative_id' => $request->civil_representative_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Civil representative assigned successfully.',
            'rep' => CivilRepresentative::find($request->civil_representative_id),
        ]);
    }
}