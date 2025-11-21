<?php
$target_dir = "uploads/";
$max_file_size = 2 * 1024 * 1024; // 2 MB
$blacklisted_extensions = [
    'php', 'php2', 'php3', 'php4', 'php5', 'php6', 'php7', 'phps', 'pht', 'phtm', 'phtml',
    'pgif', 'shtml', 'htaccess', 'phar', 'inc', 'hphp', 'ctp', 'module'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = ['success' => false, 'message' => ''];
    
    if (!isset($_FILES['file']['error']) || is_array($_FILES['file']['error'])) {
        $response['message'] = 'Invalid parameters.';
    } elseif ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $response['message'] = 'Upload failed. Error code: ' . $_FILES['file']['error'];
    } elseif ($_FILES['file']['size'] > $max_file_size) {
        $response['message'] = 'File is too large. Maximum size is 2 MB.';
    } else {
        $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        
        if (in_array($file_extension, $blacklisted_extensions)) {
            $response['message'] = 'File type not allowed.';
        } else {
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['file']['tmp_name'], $upload_path)) {
                $response['success'] = true;
                $response['message'] = 'File uploaded successfully!';
                $response['file_url'] = 'uploads/' . $new_filename;
            } else {
                $response['message'] = 'Failed to move uploaded file.';
            }
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shogunate Upload Gate</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Noto Sans', 'Segoe UI', sans-serif;
        }
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, #f7d7c4 0%, #f8c6b3 25%, #f3a29e 55%, #1c1a27 100%);
            color: #1b1614;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }
        .upload-container {
            position: relative;
            width: 95%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.92);
            border: 3px solid #c62828;
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 25px 65px rgba(28, 26, 39, 0.35);
        }
        .torii {
            position: absolute;
            width: 48px;
            height: 48px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox=\"0 0 64 64\" fill=\"#c62828\"><path d=\"M4 8h56v6H4zM14 14h8v42h-8zM42 14h8v42h-8zM10 22h44v6H10z\"/></svg>') no-repeat center/contain;
            opacity: 0.6;
        }
        .yokai-art {
            width: 100%;
            height: 180px;
            border-radius: 16px;
            background: url('IMG.jpg') center/cover no-repeat;
            margin-bottom: 1.25rem;
            border: 2px solid rgba(198, 40, 40, 0.45);
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.25);
        }
        .torii-tl { top: -24px; left: 28px; }
        .torii-tr { top: -24px; right: 28px; }
        .torii-bl { bottom: -24px; left: 28px; transform: rotate(180deg); }
        .torii-br { bottom: -24px; right: 28px; transform: rotate(180deg); }
        h1 {
            margin-bottom: 0.75rem;
            font-size: 1.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8b1a1a;
        }
        .era-tagline {
            font-style: italic;
            color: #5c3b2e;
            margin-bottom: 1.5rem;
        }
        .story {
            font-size: 0.95rem;
            color: #3b2923;
            margin-bottom: 1.75rem;
            line-height: 1.5;
        }
        #drop-area {
            border: 3px dashed rgba(140, 29, 34, 0.7);
            border-radius: 18px;
            padding: 2rem;
            transition: border-color 0.2s, transform 0.2s;
            cursor: pointer;
            background: rgba(255, 248, 239, 0.9);
        }
        #drop-area.highlight {
            border-color: #ff7043;
            transform: translateY(-4px);
        }
        .my-form p {
            margin-bottom: 0.5rem;
            color: #c62828;
            font-weight: 600;
        }
        #fileElem {
            display: none;
        }
        #upload-button {
            margin-top: 1.5rem;
            padding: 0.9rem 2.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #b71c1c, #e53935);
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s;
        }
        #upload-button:hover {
            transform: translateY(-2px);
        }
        #upload-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        #file-info {
            margin-top: 1rem;
            font-size: 0.95rem;
            color: #6d4c41;
        }
        #message {
            margin-top: 1.5rem;
            min-height: 2rem;
            font-weight: 600;
        }
        #message.success {
            color: #2e7d32;
        }
        #message.error {
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <div class="torii torii-tl"></div>
        <div class="torii torii-tr"></div>
        <div class="torii torii-bl"></div>
        <div class="torii torii-br"></div>
        <h1>Nippon Gate Upload</h1>
        <p class="era-tagline">Era IV · Ancient Japan</p>
        <div class="yokai-art" aria-label="Assembly of yokai spirits"></div>
        <p class="story">
            The traveler now stands before the yokai court, guardians of the final time stream. They demand a sacrifice—something forged by your hands.
            Surrender a file to appease their curiosity; if the spirits approve, they will return him to the present.
        </p>
        <div id="drop-area">
            <form class="my-form">
                <p>Drag and drop your file here<br>or click to select</p>
                <input type="file" id="fileElem" name="file">
            </form>
        </div>
        <button type="button" id="upload-button" style="display: none;">UPLOAD</button>
        <div id="file-info"></div>
        <div id="message"></div>
    </div>

    <script>
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('fileElem');
        const uploadButton = document.getElementById('upload-button');
        const fileInfo = document.getElementById('file-info');
        const messageDiv = document.getElementById('message');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            dropArea.classList.add('highlight');
        }

        function unhighlight() {
            dropArea.classList.remove('highlight');
        }

        dropArea.addEventListener('drop', handleDrop, false);
        dropArea.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', handleFiles);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles({ target: { files } });
        }

        function handleFiles(eventOrFiles) {
            const files = eventOrFiles.target ? eventOrFiles.target.files : eventOrFiles;
            if (!files || !files.length) {
                return;
            }
            uploadButton.style.display = 'inline-block';
            fileInfo.textContent = `Selected file: ${files[0].name}`;
        }

        uploadButton.addEventListener('click', uploadFile);

        function uploadFile() {
            const file = fileInput.files[0];
            if (!file) {
                messageDiv.textContent = 'No file selected!';
                messageDiv.className = 'error';
                return;
            }

            const formData = new FormData();
            formData.append('file', file);

            uploadButton.disabled = true;
            uploadButton.textContent = 'UPLOADING...';

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageDiv.innerHTML = `${data.message}<br><a href=\"${data.file_url}\" target=\"_blank\">View uploaded file</a>`;
                    messageDiv.className = 'success';
                } else {
                    messageDiv.textContent = data.message;
                    messageDiv.className = 'error';
                }
            })
            .catch(() => {
                messageDiv.textContent = 'An error occurred during upload.';
                messageDiv.className = 'error';
            })
            .finally(() => {
                uploadButton.disabled = false;
                uploadButton.textContent = 'UPLOAD';
                fileInput.value = '';
                fileInfo.textContent = '';
                uploadButton.style.display = 'none';
            });
        }
    </script>
</body>
</html>
