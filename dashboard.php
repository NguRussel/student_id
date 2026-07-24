<?php
session_start();
// NEW: Check if user is logged in before allowing access
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* 1. RESET BODY */
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(191, 219, 254, 0.55), transparent 30%),
                linear-gradient(135deg, #eef5ff 0%, #f8fbff 48%, #eaf3ff 100%);
        }

        /* 2. THE MENU BAR (FULL WIDTH) */
        .menu-bar {
            background-color: #ffffff;
            width: 100%;
            /* Stretches to both edges */
            height: 50px;
            display: flex;
            align-items: center;
            padding: 0 40px;
            /* Padding for the text inside */
            box-sizing: border-box;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            font-weight: 700;
            color: #1e293b;
            font-size: 1.2rem;
            position: sticky;
            /* Stays at the top when scrolling */
            top: 0;
            z-index: 1000;
        }

        .menu-bar :hover {
            color: #9bbcff;

        }

        .welcome-user {
            margin-left: auto;
            font-size: 0.95rem;
            color: #0d94df;
            white-space: nowrap;
        }

        .loading-spinner {
            position: fixed;
            inset: 0;
            z-index: 3000;
            display: grid;
            place-items: center;
            background: rgba(248, 251, 255, 0.86);
        }

        .loading-spinner::after {
            content: "";
            width: 42px;
            height: 42px;
            border: 4px solid #dbeafe;
            border-top-color: #0d94df;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* 3. THE CENTERED CONTAINER (FOR THE FORM ONLY) */
        .content-container {
            width: 100%;
            max-width: 780px;
            /* Limits the form width for readability */
            margin: 40px auto;
            /* Centers the form on the page */
            padding: 0 20px;
            box-sizing: border-box;
            transition: filter 0.2s ease, opacity 0.2s ease;
        }

        body.menu-open .content-container {
            filter: blur(2px);
            opacity: 0.7;
            pointer-events: none;
        }

        /* FORM STYLING */
        form {
            background: transparent;
            width: 100%;
        }

        .heading {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
            text-align: center;
        }

        .icon-box {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #dbeafe;
            color: #1d4ed8;
            display: grid;
            place-items: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .heading h1 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            text-align: center;
            margin-bottom: 40px;
        }

        /* INPUTS & LAYOUT */
        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }

        .photo-row {
            display: flex;
            gap: 15px;
            align-items: center;
            padding: 15px;
            border-radius: 15px;
        }

        .photo-input {
            flex: 1;
            min-width: 0;
            width: 100%;
        }

        .photo-input input[type="file"] {
            width: 100%;
        }

        .photo-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .camera-btn,
        .capture-btn,
        .close-camera-btn {
            width: auto;
            height: 46px;
            margin-top: 0;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 0.95rem;
            white-space: nowrap;
        }

        .camera-btn {
            background: #0d94df;
        }

        .close-camera-btn {
            background: #64748b;
        }

        .camera-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 4000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.5);
        }

        .camera-panel {
            width: min(100%, 420px);
            padding: 18px;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.24);
        }

        .camera-preview {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 12px;
            background: #0f172a;
            object-fit: cover;
        }

        .camera-controls {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        .photo-box {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            background: #f1f5f9;
            display: grid;
            place-items: center;
            border: 2px solid #9bbcff;
            flex-shrink: 0;
        }

        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        input,
        select {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            height: 55px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            z-index: 999;
            top: 50px;
            left: 0;
            background-color: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);

        }

        .dropdown-content .logout {
            color: #ef4444;
        }

        .dropdown-content .logout:hover {
            background-color: #b91c1c30;
            border-radius: 10px;

        }

        .dropdown-content {
            height: calc(100vh - 50px);
            width: 200px;
        }

        .dropdown-content li {
            color: #1d4ed8;
        }

        .dropdown-content li:hover {
            background-color: #e2e8f0;
            border-radius: 10px;
        }

        .dropdown-content li .active {
            background-color: #93c5fd;
            color: white;
            border-radius: 10px;
        }

        @media (max-width: 500px) {
            .two-columns {
                grid-template-columns: 1fr;
            }

            .menu-bar {
                padding: 0 20px;
            }

            .photo-row {
                gap: 10px;
                align-items: flex-start;
                padding: 8px 0;
            }

            .photo-box {
                width: 92px;
                height: 92px;
            }

            .photo-input {
                flex: 1;
                min-width: 0;
            }

            .photo-actions,
            .camera-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .camera-btn,
            .capture-btn,
            .close-camera-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- NEW: Simple loading spinner while the page finishes loading -->
    <div class="loading-spinner" id="loading-spinner"></div>

    <div class="menu-bar" onclick="toggleDropdown()">
        <div class="dashboard-icon" style="gap: 3px;"><i class="fa-solid fa-bars"></i></div>
        Dashboard
        <span class="welcome-user" id="welcome-user"></span>
    </div>

    <div class="dropdown-content" id="dropdown-content"
        style="display: none; position: absolute; z-index: 999; top: 50px; left: 0; background-color: white; padding: 10px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
        <ul style="list-style: none; margin: 0; padding: 0;">
            <li class="active" style="padding: 8px 12px; cursor: pointer;"
                onclick="window.location.href = 'dashboard.php'">
                <i class="fa-solid fa-id-card"></i> Create ID
            </li>
            <li class="profile" style="padding: 8px 12px; cursor: pointer;" onclick="window.location.href = 'card.php'">
                <i class="fa-solid fa-download"></i> Download ID
            </li>
            <li class="history" style="padding: 8px 12px; cursor: pointer;"
                onclick="window.location.href = 'history.php'"><i class="fa-solid fa-clock"></i>History</li>
            <li class="logout" style="padding: 8px 12px; cursor: pointer;"
                onclick="window.location.href = 'logout.php'"><i class="fa-solid fa-sign-out-alt"></i>Logout</li>


        </ul>
    </div>

    <div class="content-container">
        <form action="connect_info.php" method="POST" enctype="multipart/form-data">
            <div class="heading">
                <div class="icon-box"><i class="fa-solid fa-id-card"></i></div>
                <h1>Student ID Generator</h1>
            </div>
            <p class="subtitle">Fill in your details and generate a downloadable student ID card.</p>

            <div class="field">
                <label>Photo</label>
                <div class="photo-row">
                    <div class="photo-box" id="photo-box">No photo</div>
                    <div class="photo-input">
                        <div class="photo-actions">
                            <input type="file" name="photo" accept="image/*" capture="environment" required style="background-color: white; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; box-sizing: border-box;">
                            <button class="camera-btn" id="open-camera" type="button"><i class="fa-solid fa-camera"></i> Take Picture</button>
                        </div>
                        <p style="margin: 5px 0 0; font-size: 0.8rem; color: #94a3b8;">Upload passport photo</p>
                    </div>
                </div>
            </div>

            <div class="field">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>

            <div class="two-columns">
                <div class="field">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="100">100</option>
                        <option value="200">200</option>
                        <option value="300">300</option>
                        <option value="400">400</option>
                    </select>
                </div>
                <div class="field">
                    <label>Sex</label>
                    <select name="sex" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label>Matricule</label>
                <input type="text" name="matricule" placeholder="Enter your matricule" required>
            </div>

            <div class="field">
                <label>Department</label>
                <input type="text" name="department" placeholder="Computer Science" required>
            </div>

            <button type="submit">Create ID Card</button>
        </form>
    </div>

    <!-- NEW: Camera popup for taking a photo directly inside the site -->
    <div class="camera-modal" id="camera-modal">
        <div class="camera-panel">
            <video class="camera-preview" id="camera-preview" autoplay playsinline></video>
            <canvas id="camera-canvas" style="display: none;"></canvas>
            <div class="camera-controls">
                <button class="capture-btn" id="capture-photo" type="button"><i class="fa-solid fa-camera"></i> Capture</button>
                <button class="close-camera-btn" id="close-camera" type="button">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        // NEW: Show the logged-in username directly from the PHP session
        document.getElementById('welcome-user').textContent = 'Welcome, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>';

        // NEW: Hide the loading spinner after the page finishes loading
        window.addEventListener('load', function () {
            document.getElementById('loading-spinner').style.display = 'none';
        });

        function toggleDropdown() {
            var dropdown = document.getElementById("dropdown-content");
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
                document.body.classList.remove("menu-open");
            } else {
                dropdown.style.display = "block";
                document.body.classList.add("menu-open");
            }

        }

        const photoInput = document.querySelector('.photo-input input[type="file"]');
        const photoBox = document.getElementById('photo-box');

        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const imageUrl = URL.createObjectURL(file);
            photoBox.style.backgroundImage = `url(${imageUrl})`;
            photoBox.style.backgroundSize = 'cover';
            photoBox.style.backgroundPosition = 'center';
            photoBox.textContent = '';
        });

        // NEW: Open the camera, capture a photo, preview it, and attach it to the existing file input
        const openCameraButton = document.getElementById('open-camera');
        const closeCameraButton = document.getElementById('close-camera');
        const capturePhotoButton = document.getElementById('capture-photo');
        const cameraModal = document.getElementById('camera-modal');
        const cameraPreview = document.getElementById('camera-preview');
        const cameraCanvas = document.getElementById('camera-canvas');
        let cameraStream = null;

        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(function (track) {
                    track.stop();
                });
                cameraStream = null;
            }
            cameraModal.style.display = 'none';
        }

        openCameraButton.addEventListener('click', async function () {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'environment' },
                    audio: false
                });
                cameraPreview.srcObject = cameraStream;
                cameraModal.style.display = 'flex';
            } catch (error) {
                alert('Camera could not open. Please allow camera permission or use Choose File.');
            }
        });

        closeCameraButton.addEventListener('click', stopCamera);

        capturePhotoButton.addEventListener('click', function () {
            cameraCanvas.width = cameraPreview.videoWidth;
            cameraCanvas.height = cameraPreview.videoHeight;
            cameraCanvas.getContext('2d').drawImage(cameraPreview, 0, 0);

            cameraCanvas.toBlob(function (blob) {
                const capturedFile = new File([blob], 'camera-photo.jpg', { type: 'image/jpeg' });
                const fileList = new DataTransfer();
                fileList.items.add(capturedFile);
                photoInput.files = fileList.files;

                const imageUrl = URL.createObjectURL(capturedFile);
                photoBox.style.backgroundImage = `url(${imageUrl})`;
                photoBox.style.backgroundSize = 'cover';
                photoBox.style.backgroundPosition = 'center';
                photoBox.textContent = '';

                stopCamera();
            }, 'image/jpeg', 0.92);
        });

        function createCard() {
            // This function will be called after form submission to trigger the download of the generated ID card.
            // You can implement the logic to handle the file download here, such as creating a link to the generated card and simulating a click on it.



        }
    </script>
</body>

</html>
