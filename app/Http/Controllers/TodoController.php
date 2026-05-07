<?php
namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // GET ALL
    public function getTodos()
    {
        return response()->json(Todo::all());
    }

    // CREATE
    public function createTodo(Request $request)
    {
        // Validation
        $request->validate([
            'text' => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found with that email'], 404);
        }

        $todo = Todo::create([
            'text' => $request->text,
            'user_id' => $user->id
        ]);

        return response()->json($todo, 201);
    }

    // GET
    public function getTodosByUser($email)
    {
        $user = \App\Models\User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $todos = Todo::where('user_id', $user->id)->get();

        return response()->json($todos);
    }

    // DELETE
    public function deleteTodo($id)
    {
        Todo::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }

    // TOGGLE
    public function toggleTodo($id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $todo->completed = !$todo->completed;
        $todo->save();

        return response()->json($todo);
    }
}