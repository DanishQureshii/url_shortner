<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateModal"> Generate </button>

<div class="modal fade" id="generateModal" tabindex="-1" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title" id="generateModalLabel">Generate Short URLs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="generateForm" action="{{ route('admin.shorten') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="original_url" class="form-label">Long URL</label>
                            <input type="text" class="form-control" id="original_url" placeholder="e.g. https://sembark.com/travel-software/features/best-itinerary-builder" name="original_url" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Generate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>