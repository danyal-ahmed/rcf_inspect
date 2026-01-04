<?php
session_start();
?>

<style>
    .progress {
        margin-bottom: 0px;
    }
    .delete-icon {
        cursor: pointer;
        color: red;
        font-weight: bold;
        float: right;
        margin-top: -10px;
    }
    .file-item {
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        position: relative;
    }
    .file-name {
        display: inline-block;
        margin-right: 10px;
    }
    .browse-btn {
        display: flex;
        align-items: center;
    }
    .browse-btn input[type="file"] {
        display: none;
    }
    .browse-btn label {
        background-color: #007bff;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
    }
    .browse-btn label:hover {
        background-color: #0056b3;
    }

    .progress-container {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
    }
    .progress-bar {
        background-color: #4caf50;
        height: 20px;
        width: 0%;
        transition: width 0.4s;
    }
    .error-message {
        position: absolute;
        top: 25px; /* Adjust to provide space above the progress bar */
        left: 0;
        right: 0;
        color: red;
        font-weight: bold;
        display: none; /* Initially hidden */
    }
</style>


<div id="fileUploadModal" class="modal fade"  tabindex="-1" role="dialog" aria-labelledby="fileUploadModalLabel">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
                <center>
                    <h3 class="modal-title">Upload New Files</h3>
                </center>
            </div>
            <div class="modal-body">
                
                <div class="form-group">
                    <div class="browse-btn">
                        <label for="fileInput">Browse File(s)</label>
                        <input type="file" id="fileInput" name="file[]" multiple>
                    </div>
                </div>
                <div id="fileList"></div>                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="uploadBtn">Attach</button>
                <button type="button" class="btn btn-success" id="submitBtn" style="display: none;" onclick="add_station_files()">Save</button>
            </div>
        </div>

    </div>
</div>

<?php
unset($_SESSION['uploaded_files']);
unset($_SESSION['uploaded_files_details']);
?>
