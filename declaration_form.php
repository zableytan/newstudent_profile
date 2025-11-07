<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 20px auto;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        .form-group input[type="checkbox"] {
            margin-right: 10px;
        }
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            resize: vertical;
        }
        .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #0056b3;
        }
        .signature-pad {
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
            cursor: crosshair;
        }
        .signature-options {
            margin-top: 20px;
            margin-bottom: 15px;
        }
        .signature-options label {
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>VII. DECLARATION</h2>
        <form action="save_declaration.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <input type="checkbox" id="declaration_agree" name="declaration_agree" value="agreed" required>
                <label for="declaration_agree">I hereby declare that the information provided is true and correct to the best of my knowledge.</label>
            </div>

            <div class="form-group">
                <label for="additional_comments">Additional Comments (Optional):</label>
                <textarea id="additional_comments" name="additional_comments" rows="5"></textarea>
            </div>

            <div class="form-group signature-options">
                <label>E-Signature:</label>
                <input type="radio" id="upload_signature_radio" name="signature_method" value="upload" checked>
                <label for="upload_signature_radio">Upload Signature Image</label>
                <input type="radio" id="draw_signature_radio" name="signature_method" value="draw">
                <label for="draw_signature_radio">Draw Signature</label>
            </div>

            <div class="form-group" id="upload_signature_section">
                <label for="e_signature_upload">Upload Signature Image:</label>
                <input type="file" id="e_signature_upload" name="e_signature_upload" accept="image/*">
            </div>

            <div class="form-group" id="draw_signature_section" style="display: none;">
                <label>Draw Your Signature:</label>
                <canvas id="signature_pad" class="signature-pad" width="400" height="200"></canvas>
                <button type="button" id="clear_signature">Clear Signature</button>
                <input type="hidden" name="e_signature_data" id="e_signature_data">
            </div>

            <button type="submit" class="btn-submit">Submit Declaration</button>
        </form>
    </div>

    <script>
        const uploadRadio = document.getElementById('upload_signature_radio');
        const drawRadio = document.getElementById('draw_signature_radio');
        const uploadSection = document.getElementById('upload_signature_section');
        const drawSection = document.getElementById('draw_signature_section');
        const signaturePad = document.getElementById('signature_pad');
        const clearButton = document.getElementById('clear_signature');
        const signatureDataInput = document.getElementById('e_signature_data');
        const form = document.querySelector('form');

        const ctx = signaturePad.getContext('2d');
        let drawing = false;

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            signaturePad.width = signaturePad.offsetWidth * ratio;
            signaturePad.height = signaturePad.offsetHeight * ratio;
            ctx.scale(ratio, ratio);
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, signaturePad.width, signaturePad.height);
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        function startDrawing(e) {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(e.offsetX, e.offsetY);
        }

        function draw(e) {
            if (!drawing) return;
            ctx.lineTo(e.offsetX, e.offsetY);
            ctx.stroke();
        }

        function stopDrawing() {
            drawing = false;
        }

        signaturePad.addEventListener('mousedown', startDrawing);
        signaturePad.addEventListener('mousemove', draw);
        signaturePad.addEventListener('mouseup', stopDrawing);
        signaturePad.addEventListener('mouseout', stopDrawing);

        clearButton.addEventListener('click', () => {
            ctx.clearRect(0, 0, signaturePad.width, signaturePad.height);
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, signaturePad.width, signaturePad.height);
            signatureDataInput.value = '';
        });

        uploadRadio.addEventListener('change', () => {
            uploadSection.style.display = 'block';
            drawSection.style.display = 'none';
            signatureDataInput.value = ''; // Clear drawn signature data
        });

        drawRadio.addEventListener('change', () => {
            uploadSection.style.display = 'none';
            drawSection.style.display = 'block';
            document.getElementById('e_signature_upload').value = ''; // Clear uploaded file
            resizeCanvas(); // Ensure canvas is ready for drawing
        });

        form.addEventListener('submit', (event) => {
            if (drawRadio.checked && !ctx.getImageData(0, 0, signaturePad.width, signaturePad.height).data.some(channel => channel !== 0)) {
                alert('Please draw your signature or select the upload option.');
                event.preventDefault();
                return;
            }
            if (drawRadio.checked) {
                signatureDataInput.value = signaturePad.toDataURL();
            }
        });
    </script>
</body>
</html>