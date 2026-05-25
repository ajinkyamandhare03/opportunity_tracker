<?php

namespace App\Http\Controllers;
use App\Models\Opportunity;
use App\Http\Requests\UpdateOpportunityRequest;
use Illuminate\Support\Facades\Log;

class OpportunityController extends Controller
{
    /**
     * Display the pipeline dashboard view.
     */
    public function index()
    {
        $opportunities = Opportunity::all();
        return view('opportunities.index', compact('opportunities')); // 👈 Ensure 'opportunities.' has an s
    }

    /**
     * Update the pipeline data based on form stage submission.
     */
    public function updateStage(UpdateOpportunityRequest $request,int $id)
    {
        $opportunity = Opportunity::findOrFail($id);

        // Grab values that have passed through the dynamic UpdateOpportunityRequest rules
        $validatedData = $request->validated();

        // Special handling for array inputs (converting arrays from competing_bidders to plain array)
        if ($request->has('competing_bidders')) {
            // Filter out empty rows from your submission block
            $validatedData['competing_bidders'] = array_filter($request->input('competing_bidders'), fn($value) => !is_null($value) && $value !== '');
        }

        // Apply changes to the DB record
        $opportunity->update($validatedData);

        // LOSS / CANCELLED OUTCOME LOOP
        // As defined by your workflow, if the status hits a loss branch, fire the AI loop
        if (in_array($request->input('status'), [Opportunity::STAGE_LOST, Opportunity::STAGE_CANCELLED])) {
            $this->triggerAiReanalysisLoop($opportunity);
        }

        return redirect()->route('opportunities.index')->with('success', 'Opportunity stage updated successfully!');
    }

    /**
     * Simulates backend AI feedback engine mentioned in the workflow diagram
     */
    protected function triggerAiReanalysisLoop(Opportunity $opportunity)
    {
        Log::info("AI Re-Analysis Loop Fired automatically for Opportunity ID: {$opportunity->id}");

        // Update database log state flag
        $opportunity->update(['ai_reanalysed' => true]);
    }
}
