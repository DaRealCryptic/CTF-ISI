<?php
$target_dir = "uploads/";
$max_file_size = 2 * 1024 * 1024; // 2 MB cap for beginners

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $response = ['success' => false, 'message' => ''];

    if (!isset($_FILES['file']['error']) || is_array($_FILES['file']['error'])) {
        $response['message'] = 'Invalid parameters.';
    } elseif ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $response['message'] = 'Upload failed. Error code: ' . $_FILES['file']['error'];
    } elseif ($_FILES['file']['size'] > $max_file_size) {
        $response['message'] = 'File is too large. Maximum size is 2 MB.';
    } else {
        $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $target_dir . $new_filename;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0730, true);
        }

        if (move_uploaded_file($_FILES['file']['tmp_name'], $upload_path)) {
            $response['success'] = true;
            $response['message'] = 'File uploaded successfully!';
            $response['file_url'] = 'uploads/' . $new_filename;
        } else {
            $response['message'] = 'Failed to move uploaded file.';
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
    <title>Egyptian Gateway Upload</title>
    <style>
        :root {
            color-scheme: dark;
            --sand: #c2a665;
            --sand-dark: #8f7a3f;
            --night: #150f0a;
            --accent: #f9e27d;
            --accent-dark: #d9b64c;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Cinzel", "Papyrus", "Garamond", serif;
            background: radial-gradient(circle at top, rgba(249,226,125,0.15), transparent 60%) #0d0905;
            min-height: 100vh;
            margin: 0;
            color: #f4ecd4;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(120deg, rgba(255,255,255,0.04) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.04) 50%, rgba(255,255,255,0.04) 75%, transparent 75%, transparent);
            background-size: 160px 160px;
            opacity: 0.1;
            pointer-events: none;
        }

        main {
            position: relative;
            margin: 3rem;
            max-width: 520px;
            padding: 2.5rem 2rem;
            background: rgba(11, 8, 3, 0.85);
            border: 2px solid var(--sand);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7), inset 0 0 40px rgba(242, 212, 128, 0.1);
        }

        main::before {
            content: "𓂀 𓊹 𓆣";
            font-size: 1.5rem;
            letter-spacing: 0.5rem;
            color: rgba(249, 226, 125, 0.4);
            position: absolute;
            top: 1rem;
            left: 50%;
            transform: translateX(-50%);
        }

        h1 {
            margin-bottom: 0.5rem;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 0.2rem;
        }

        p {
            margin: 0 auto 1.5rem;
            line-height: 1.6;
            max-width: 36ch;
            color: #ebdeba;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        input[type="file"] {
            padding: 0.6rem;
            border: 1px dashed var(--sand);
            border-radius: 10px;
            background: rgba(242, 212, 128, 0.05);
            color: inherit;
        }

        button {
            cursor: pointer;
            padding: 0.9rem;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--sand), var(--accent));
            color: #1a1208;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.15rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(242, 212, 128, 0.35);
        }

        #result {
            margin-top: 1.5rem;
            min-height: 1.5rem;
        }

        a {
            color: var(--accent);
        }

        footer {
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #c7b376;
        }
    </style>
</head>
<body>
    <main>
        <h1>The Egyptian Gate</h1>
        <p>Time fractures left you stranded in Kemet. Offer your artifact (2&nbsp;MB max) to the priests of upload and reveal the path to the next era.</p>
        <form id="upload-form">
            <input type="file" name="file" id="file-input" required>
            <button type="submit">Place the Offering</button>
        </form>
        <div id="result"></div>
        <footer>Only those who control their artifacts reach Greece.</footer>
    </main>
    <script>
        const form = document.getElementById('upload-form');
        const result = document.getElementById('result');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const data = new FormData(form);
            result.textContent = 'Uploading...';
            try {
                const response = await fetch('', {
                    method: 'POST',
                    body: data
                });
                const payload = await response.json();
                result.textContent = payload.message;
                if (payload.file_url) {
                    const link = document.createElement('a');
                    link.href = payload.file_url;
                    link.textContent = 'View uploaded file';
                    link.target = '_blank';
                    result.appendChild(document.createElement('br'));
                    result.appendChild(link);
                }
            } catch (err) {
                result.textContent = 'Unexpected error: ' + err.message;
            }
        });
    </script>
</body>
</html>
