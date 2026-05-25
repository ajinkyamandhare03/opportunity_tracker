<?php

namespace App\Http\Requests;

use App\Models\Opportunity;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOpportunityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // ⚠️ Make sure this is set to true so your updates aren't blocked!
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $targetStatus = $this->input('status');
        $rules = [
            'status' => 'required|string',
        ];

        // Dynamic validation matching your business workflow chart
        switch ($targetStatus) {
            case Opportunity::STAGE_FEED_DESIGN:
                $rules['consultant_details'] = 'required|string';
                break;

            case Opportunity::STAGE_BIDDING:
                $rules['competing_bidders'] = 'required|array';
                $rules['competing_bidders.*'] = 'required|string';
                $rules['bid_status'] = 'required|string';
                break;

            case Opportunity::STAGE_WIN:
                $rules['winner_name'] = 'required|string';
                $rules['order_value'] = 'required|numeric|min:0';
                break;

            case Opportunity::STAGE_LOST:
            case Opportunity::STAGE_CANCELLED:
                $rules['reason_for_loss'] = 'required|string';
                break;
        }

        return $rules;
    }
}
