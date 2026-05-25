<div class="card shadow-sm mb-4" x-data="{ currentStage: '{{ $opportunity->status }}' }">
    <div class="card-header bg-white font-weight-bold">
        <strong>Project:</strong> {{ $opportunity->title }} |
        <span class="text-uppercase text-muted small">Current State: {{ $opportunity->status }}</span>
    </div>
    <div class="card-body">

        <div class="row g-2 text-center mb-4">
            <div class="col"><div class="stage-box" :class="currentStage === 'feed_design' ? 'stage-active' : ''">Feed Design</div></div>
            <div class="col"><div class="stage-box" :class="currentStage === 'budget_approval' ? 'stage-active' : ''">Budget Approval</div></div>
            <div class="col"><div class="stage-box" :class="currentStage === 'tender_floating' ? 'stage-active' : ''">Tender Floating</div></div>
            <div class="col"><div class="stage-box" :class="currentStage === 'bidding' ? 'stage-active' : ''">Bidding</div></div>
            <div class="col"><div class="stage-box" :class="['win','lost','cancelled'].includes(currentStage) ? 'outcome-win' : ''">Win / Lost Outcome</div></div>
        </div>

        <form action="{{ route('opportunities.update-stage', $opportunity->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Transition To Target Stage:</label>
                    <select name="status" class="form-select" x-model="currentStage">
                        <option value="feed_design">Feed Design Stage</option>
                        <option value="budget_approval">Budget Approval</option>
                        <option value="tender_floating">Tender Floating</option>
                        <option value="bidding">Bidding Stage</option>
                        <option value="win">WIN</option>
                        <option value="lost">LOST</option>
                        <option value="cancelled">CANCELLED</option>
                    </select>
                </div>

                <div class="col-md-8 mt-3 mt-md-0">
                    <div x-show="currentStage === 'feed_design'">
                        <label class="form-label">Enter Consultant Details:</label>
                        <input type="text" name="consultant_details" value="{{ $opportunity->consultant_details }}" class="form-control">
                    </div>

                    <div x-show="currentStage === 'bidding'">
                        <div class="row">
                            <div class="col">
                                <label class="form-label">Names of Competing Bidders:</label>
                                <input type="text" name="competing_bidders[]" class="form-control" placeholder="Company A">
                            </div>
                            <div class="col">
                                <label class="form-label">Track Bid Status:</label>
                                <input type="text" name="bid_status" value="{{ $opportunity->bid_status }}" class="form-control" placeholder="In Progress">
                            </div>
                        </div>
                    </div>

                    <div x-show="currentStage === 'win'">
                        <div class="row">
                            <div class="col">
                                <label class="form-label">Record Winner Name:</label>
                                <input type="text" name="winner_name" value="{{ $opportunity->winner_name }}" class="form-control">
                            </div>
                            <div class="col">
                                <label class="form-label">Confirm Order Value ($):</label>
                                <input type="number" name="order_value" value="{{ $opportunity->order_value }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div x-show="['lost', 'cancelled'].includes(currentStage)">
                        <label class="form-label text-danger fw-bold">Record Reason for Loss:</label>
                        <textarea name="reason_for_loss" class="form-control" rows="1">{{ $opportunity->reason_for_loss }}</textarea>
                        <div class="form-text text-warning">🔄 Loss auto-triggers AI engine re-analysis loop for competitive intelligence.</div>
                    </div>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-dark">Update Process Stage</button>
            </div>
        </form>

    </div>
</div>
