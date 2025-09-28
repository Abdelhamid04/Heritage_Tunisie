// validateForm.js

function validateForm() {
    var title = document.getElementById('title').value;
    var image = document.getElementById('image').files[0];
    var description = document.getElementById('description').value;

    // Check title
    if (!title || title.length > 20) {
        alert("Le titre doit être rempli et ne doit pas dépasser 20 caractères.");
        return false;  
    }

    // Check description
    if (!description) {
        alert("La description est requise.");
        return false;  
    }

    // Check image
    if (!image) {
        alert("Veuillez sélectionner une image.");
        return false;  
    }

    // Check file extension
    var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    var fileExtension = image.name.split('.').pop().toLowerCase();
    if (!allowedExtensions.includes(fileExtension)) {
        alert("L'image doit être au format JPG, PNG ou GIF.");
        return false; 
    }

    // Check file size
    if (image.size > 2 * 1024 * 1024) { // 2 MB
        alert("L'image ne doit pas dépasser 2 Mo.");
        return false; 
    }

    return true; 
}

// Function to reset form fields
function resetForm() {
    document.getElementById('title').value = '';
    document.getElementById('image').value = '';
    document.getElementById('description').value = '';
}

// Event listener to reset form on button click
document.querySelector('button[type="reset"]').addEventListener('click', resetForm);

// Optional: Preview image before upload
document.getElementById('image').addEventListener('change', function(event) {
    var file = event.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var imgPreview = document.createElement('img');
            imgPreview.src = e.target.result;
            imgPreview.style.maxWidth = '200px'; // Set max width for preview
            imgPreview.style.marginTop = '10px';
            document.body.appendChild(imgPreview); // Append preview to body or a specific div
        }
        reader.readAsDataURL(file);
    }
});