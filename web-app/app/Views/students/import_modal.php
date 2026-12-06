<div class="p-4">

    <!-- Upload Zone -->
    <div id="importStep1">
        <div class="upload-zone" id="uploadZone">
            <i class="fas fa-cloud-upload-alt"></i>
            <h6>Click to upload or drag & drop</h6>
            <small>CSV file with columns: <b>student_id, last_name, first_name, middle_name, section, year_level</b></small>
            <input type="file" id="csvFile" accept=".csv,.txt" style="display:none;">
        </div>

        <div id="fileInfo" class="mt-3" style="display:none;">
            <div class="alert alert-info py-2 small mb-0">
                <i class="fas fa-file-csv mr-1"></i>
                <b id="fileName">—</b>
                <span class="text-muted ml-2">(<span id="fileSize">0 KB</span>)</span>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6 mb-2">
                <label class="import-label">Default Section</label>
                <select id="defaultSection" class="form-control import-input">
                    <option value="A" selected>A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
                <small class="text-muted" style="font-size:0.72rem;">Used if CSV row has no section.</small>
            </div>
            <div class="col-md-6 mb-2">
                <label class="import-label">Course</label>
                <input type="text" id="course"
                       class="form-control import-input"
                       value="Bachelor of Science in Information Technology"
                       readonly
                       style="background:#f8fafc;">
            </div>
        </div>
    </div>

    <!-- Preview Step -->
    <div id="importStep2" style="display:none;">
        <div class="row mb-3">
            <div class="col-3">
                <div class="import-summary">
                    <div class="value text-primary" id="sumTotal">0</div>
                    <div class="label">Total</div>
                </div>
            </div>
            <div class="col-3">
                <div class="import-summary">
                    <div class="value text-success" id="sumNew">0</div>
                    <div class="label">New</div>
                </div>
            </div>
            <div class="col-3">
                <div class="import-summary">
                    <div class="value text-warning" id="sumDup">0</div>
                    <div class="label">Duplicate</div>
                </div>
            </div>
            <div class="col-3">
                <div class="import-summary">
                    <div class="value text-danger" id="sumErr">0</div>
                    <div class="label">Error</div>
                </div>
            </div>
        </div>

        <div class="import-preview-wrap">
            <table class="table table-hover mb-0" style="font-size:0.8rem;">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Status</th>
                        <th>Student ID</th>
                        <th>Last Name</th>
                        <th>First Name</th>
                        <th>Year</th>
                        <th>Section</th>
                    </tr>
                </thead>
                <tbody id="previewBody"></tbody>
            </table>
        </div>
    </div>

    <!-- Result Step -->
    <div id="importStep3" style="display:none;">
        <div class="text-center py-3">
            <i class="fas fa-check-circle" style="font-size:4rem; color:#10b981;"></i>
            <h5 class="font-weight-bold mt-3 mb-1">Import Complete!</h5>
            <p class="text-muted mb-4">Here's a summary of what was processed.</p>
        </div>

        <div class="row mb-3">
            <div class="col-4">
                <div class="import-summary">
                    <div class="value text-success" id="resInserted">0</div>
                    <div class="label">Inserted</div>
                </div>
            </div>
            <div class="col-4">
                <div class="import-summary">
                    <div class="value text-warning" id="resSkipped">0</div>
                    <div class="label">Skipped</div>
                </div>
            </div>
            <div class="col-4">
                <div class="import-summary">
                    <div class="value text-danger" id="resFailed">0</div>
                    <div class="label">Failed</div>
                </div>
            </div>
        </div>

        <div id="resultErrors" class="alert alert-danger py-2 small" style="display:none;">
            <b>Errors:</b>
            <ul id="resultErrorList" class="mb-0 mt-1 pl-3"></ul>
        </div>
    </div>

    <!-- Footer -->
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">

        <button type="button" id="btnBack"
                class="btn btn-link text-muted btn-sm font-weight-bold"
                style="display:none;">
            <i class="fas fa-arrow-left mr-1"></i> Upload Different File
        </button>

        <div class="ml-auto d-flex" style="gap: 0.5rem;">

            <button type="button" class="btn btn-secondary btn-sm px-4 rounded-pill font-weight-bold"
                    data-dismiss="modal" id="btnCancel">
                Cancel
            </button>

            <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill font-weight-bold"
                    id="btnPreview" disabled>
                <i class="fas fa-search mr-1"></i> Preview Data
            </button>

            <button type="button" class="btn btn-success btn-sm px-4 rounded-pill font-weight-bold"
                    id="btnImport" style="display:none;">
                <i class="fas fa-check mr-1"></i> Import <span id="importCount">0</span> Students
            </button>

            <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill font-weight-bold"
                    id="btnDone" style="display:none;"
                    data-dismiss="modal">
                <i class="fas fa-check mr-1"></i> Done
            </button>

        </div>
    </div>

</div>