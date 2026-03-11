<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    
    public function index()
    {
        $loans = Loan::all();
        return response()->json([
            'message'=>'Liste des emprunts',
            'data'=>$loans
        ],200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name'=>'required',
            'borrower_email'=>'required|email',
            'book_title'=>'required',
            'borrowed_at' => 'nullable|date',
            'due_date' => 'required|date|after_or_equal:borrowed_at',
        ]);

        $loan = Loan::create($request->all());

        return response()->json([
            'message' => 'Loan created',
            'data' => $loan
        ],201);
    }


    public function show($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }

        return response()->json([
            'message'=>'Emprunt trouvé',
            'data'=>$loan
        ],200);    
    }

    public function update(Request $request, $id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }

        $loan->update($request->all());

        return response()->json([
            'message'=>'Emprunt mis à jour',
            'data'=>$loan
        ],200);
    }


    public function returnBook($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }


        $loan->returned = true;
        $loan->status = 'returned';
        $loan->save();

        return response()->json([
            'message'=>'Emprunt retourné',
            'data'=>$loan
        ],200);
    }


    public function destroy($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }

        $loan->delete();

        return response()->json(null, 204);
    }
}