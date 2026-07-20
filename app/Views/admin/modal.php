<!-- Add / Edit Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="roleForm" autocomplete="off">

                <?= csrf_field() ?>

                <input type="hidden" name="id" id="role_id">

                <div class="modal-header bg-primary">

                    <h5 class="modal-title" id="roleModalLabel">
                        <i class="fas fa-user-shield mr-2"></i>
                        Add New Role
                    </h5>

                    <button type="button"
                            class="close text-white"
                            data-dismiss="modal"
                            aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>


                <div class="modal-body">

                    <div class="row">

                        <!-- Role Code -->
                        <div class="col-md-4">

                            <div class="form-group">

                                <label>
                                    Role Code
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <div class="input-group-prepend">

                                        <span class="input-group-text">
                                            <i class="fas fa-code"></i>
                                        </span>

                                    </div>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="code"
                                        name="code"
                                        maxlength="30"
                                        placeholder="ADMIN">

                                </div>

                                <small class="text-danger" id="error_code"></small>

                            </div>

                        </div>


                        <!-- Role Name -->
                        <div class="col-md-8">

                            <div class="form-group">

                                <label>
                                    Role Name
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <div class="input-group-prepend">

                                        <span class="input-group-text">
                                            <i class="fas fa-user-tag"></i>
                                        </span>

                                    </div>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="name"
                                        name="name"
                                        maxlength="100"
                                        placeholder="Administrator">

                                </div>

                                <small class="text-danger" id="error_name"></small>

                            </div>

                        </div>


                        <!-- Description -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>Description</label>

                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="4"
                                    placeholder="Role description..."></textarea>

                            </div>

                        </div>


                        <!-- Display Order -->
                        <div class="col-md-4">

                            <div class="form-group">

                                <label>Display Order</label>

                                <div class="input-group">

                                    <div class="input-group-prepend">

                                        <span class="input-group-text">

                                            <i class="fas fa-sort-numeric-down"></i>

                                        </span>

                                    </div>

                                    <input
                                        type="number"
                                        class="form-control"
                                        id="display_order"
                                        name="display_order"
                                        value="0">

                                </div>

                            </div>

                        </div>


                        <!-- Status -->
                        <div class="col-md-4">

                            <div class="form-group">

                                <label>Status</label>

                                <select
                                    class="form-control"
                                    id="is_active"
                                    name="is_active">

                                    <option value="1">
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="modal-footer justify-content-between">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        <i class="fas fa-times mr-1"></i>

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="btnSaveRole">

                        <i class="fas fa-save mr-1"></i>

                        Save Role

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Loading Modal -->
<div class="modal fade"
     id="loadingModal"
     data-backdrop="static"
     data-keyboard="false">

    <div class="modal-dialog modal-sm modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body text-center p-4">

                <div class="spinner-border text-primary mb-3"></div>

                <h5>Please Wait...</h5>

                <small class="text-muted">

                    Saving data...

                </small>

            </div>

        </div>

    </div>

</div>