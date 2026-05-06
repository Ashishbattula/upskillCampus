function validateUploadForm() {
    const studentName = document.getElementById("student_name").value.trim();
    const fileTitle = document.getElementById("file_title").value.trim();
    const category = document.getElementById("file_category").value;
    const fileInput = document.getElementById("uploaded_file");

    if (studentName === "" || fileTitle === "" || category === "") {
        alert("Please fill all required details.");
        return false;
    }

    if (fileInput.files.length === 0) {
        alert("Please select a file to upload.");
        return false;
    }

    const file = fileInput.files[0];
    const maxSize = 10 * 1024 * 1024;
    const allowedExtensions = ["pdf", "doc", "docx", "ppt", "pptx", "txt", "jpg", "jpeg", "png", "zip"];
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (!allowedExtensions.includes(fileExtension)) {
        alert("Invalid file type. Allowed: PDF, DOC, DOCX, PPT, PPTX, TXT, JPG, PNG, ZIP.");
        return false;
    }

    if (file.size > maxSize) {
        alert("File size must be below 10 MB.");
        return false;
    }

    return true;
}

setTimeout(() => {
    const message = document.querySelector(".message");
    if (message) {
        message.style.display = "none";
    }
}, 4000);
