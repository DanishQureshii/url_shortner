<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOtsModal"> Invite </button>

<div class="modal fade" id="addOtsModal" tabindex="-1" aria-labelledby="addOtsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title" id="addOtsModalLabel">Add New Invitation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="otsForm" action="{{ route('addnew.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Admin Name..." name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" placeholder="ex.sample@example.com" name="email" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-control" name="role" id="role" required>
                                <option value="">Select</option>
                                <option value="admin">Admin</option>
                                <option value="member">Member</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Send Invitation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>