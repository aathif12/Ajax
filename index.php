<!doctype html>
<html>

<head>
    <title>AJAX PHP Form</title>
    <style>
        @import "style.css";
    </style>
</head>

<body>

    <div class="card">
        <p class="card-label">Registration</p>
        <h2>User Form</h2>

        <form id="userForm">
            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required />
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required />
            </div>

            <div class="field">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone" required />
            </div>

            <button type="submit" id="submitBtn">Submit</button>
        </form>

        <p id="response"></p>
    </div>

    <!-- IMAGE UPLOAD CARD -->
    <div class="card">
        <p class="card-label">Upload</p>
        <h2>Image Upload</h2>

        <form id="imageForm">
            <div class="field">
                <label for="title">Image Title</label>
                <input type="text" id="title" name="title" placeholder="Enter image title" required />
            </div>

            <div class="field">
                <label for="image">Select Image</label>
                <input type="file" id="image" name="image" accept="image/*" required />
            </div>

            <div id="imagePreview" style="display:none; margin: 10px 0;">
                <img id="previewImg" style="max-width: 200px; max-height: 200px; border-radius: 8px;" />
            </div>

            <button type="submit" id="imageSubmitBtn">Upload Image</button>
        </form>

        <p id="imageResponse"></p>
    </div>

    <div class="table-card">
        <p class="card-label">Records</p>
        <h2>All Users</h2>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr>
                    <td colspan="6" class="empty-state">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- IMAGES TABLE -->
    <div class="table-card">
        <p class="card-label">Gallery</p>
        <h2>Uploaded Images</h2>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Filename</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="imageTableBody">
                <tr>
                    <td colspan="6" class="empty-state">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="modal-overlay" style="display:none;">
        <div class="modal">
            <p class="card-label">Edit Record</p>
            <h2>Update User</h2>
            <input type="hidden" id="editId" />
            <div class="field">
                <label for="editName">Full Name</label>
                <input type="text" id="editName" placeholder="Enter name" required />
            </div>
            <div class="field">
                <label for="editEmail">Email Address</label>
                <input type="email" id="editEmail" placeholder="Enter email" required />
            </div>
            <div class="field">
                <label for="editPhone">Phone Number</label>
                <input type="tel" id="editPhone" placeholder="Enter phone" required />
            </div>
            <div class="modal-actions">
                <button type="button" id="saveEditBtn" onclick="saveUpdate()">Save Changes</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>
            <p id="modalResponse"></p>
        </div>
    </div>

    <!-- EDIT IMAGE MODAL -->
    <div id="editImageModal" class="modal-overlay" style="display:none;">
        <div class="modal">
            <p class="card-label">Edit Image</p>
            <h2>Update Image</h2>
            <input type="hidden" id="editImageId" />
            <div class="field">
                <label for="editImageTitle">Image Title</label>
                <input type="text" id="editImageTitle" placeholder="Enter title" required />
            </div>
            <div class="field">
                <label for="editImage">Change Image (optional)</label>
                <input type="file" id="editImage" name="editImage" accept="image/*" />
            </div>
            <div id="currentImagePreview" style="margin: 10px 0;">
                <p style="font-size: 14px; color: #666;">Current Image:</p>
                <img id="currentImg" style="max-width: 200px; max-height: 200px; border-radius: 8px;" />
            </div>
            <div class="modal-actions">
                <button type="button" id="saveImageEditBtn" onclick="saveImageUpdate()">Save Changes</button>
                <button type="button" class="btn-cancel" onclick="closeImageModal()">Cancel</button>
            </div>
            <p id="imageModalResponse"></p>
        </div>
    </div>

    <script>
        document.getElementById("userForm").addEventListener("submit", function (e) {
            e.preventDefault();

            const btn = document.getElementById("submitBtn");
            const response = document.getElementById("response");

            btn.textContent = "Submitting...";
            btn.classList.add("loading");
            response.className = "";
            response.style.display = "none";

            let formData = new FormData(this);
            formData.append("action", "save");

            fetch("action.php", { method: "POST", body: formData })
                .then(res => res.text())
                .then(data => {
                    response.innerHTML = data;
                    response.className = "success";
                    response.style.display = "block";
                    btn.textContent = "Submit";
                    btn.classList.remove("loading");
                    this.reset();
                    fetchData();
                })
                .catch(() => {
                    response.innerHTML = "Something went wrong. Please try again.";
                    response.className = "error";
                    response.style.display = "block";
                    btn.textContent = "Submit";
                    btn.classList.remove("loading");
                });
        });

        // Image Preview
        document.getElementById("image").addEventListener("change", function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    document.getElementById("previewImg").src = event.target.result;
                    document.getElementById("imagePreview").style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                document.getElementById("imagePreview").style.display = "none";
            }
        });

        // Image Form Submission
        document.getElementById("imageForm").addEventListener("submit", function (e) {
            e.preventDefault();

            const btn = document.getElementById("imageSubmitBtn");
            const response = document.getElementById("imageResponse");

            btn.textContent = "Uploading...";
            btn.disabled = true;
            response.className = "";
            response.style.display = "none";

            let formData = new FormData(this);
            formData.append("action", "upload");

            fetch("uploads/uploads.php", { method: "POST", body: formData })
                .then(res => {
                    console.log('Response status:', res.status);
                    return res.text();
                })
                .then(text => {
                    console.log('Response text:', text);
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            response.innerHTML = data.message;
                            response.className = "success";
                            document.getElementById("imageForm").reset();
                            document.getElementById("imagePreview").style.display = "none";
                            fetchImages();
                        } else {
                            response.innerHTML = data.message;
                            response.className = "error";
                        }
                    } catch (e) {
                        console.error('JSON parse error:', e);
                        response.innerHTML = "Server error: " + text.substring(0, 100);
                        response.className = "error";
                    }
                    response.style.display = "block";
                    btn.textContent = "Upload Image";
                    btn.disabled = false;
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    response.innerHTML = "Something went wrong. Please try again. Error: " + err.message;
                    response.className = "error";
                    response.style.display = "block";
                    btn.textContent = "Upload Image";
                    btn.disabled = false;
                });
        });

        function fetchData() {
            let formData = new FormData();
            formData.append("action", "fetch");

            fetch("action.php", { method: "POST", body: formData })
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById("tableBody");
                    if (data.length > 0) {
                        tbody.innerHTML = "";
                        data.forEach(user => {
                            const tr = document.createElement("tr");
                            tr.innerHTML = `
                                <td>${user.id}</td>
                                <td>${user.name}</td>
                                <td>${user.email}</td>
                                <td>${user.phone}</td>
                                <td>${user.created_at}</td>
                                <td class="action-btns">
                                    <button class="btn-edit" onclick="openEditModal(${user.id}, '${user.name}', '${user.email}', '${user.phone}')">Edit</button>
                                    <button class="btn-delete" onclick="deleteUser(${user.id})">Delete</button>
                                </td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6" class="empty-state">No data found</td></tr>`;
                    }
                })
                .catch(() => {
                    document.getElementById("tableBody").innerHTML =
                        `<tr><td colspan="6" class="empty-state">Failed to load data</td></tr>`;
                });
        }

        function openEditModal(id, name, email, phone) {
            document.getElementById("editId").value = id;
            document.getElementById("editName").value = name;
            document.getElementById("editEmail").value = email;
            document.getElementById("editPhone").value = phone;
            document.getElementById("modalResponse").className = "";
            document.getElementById("modalResponse").textContent = "";
            document.getElementById("editModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }

        document.getElementById("editModal").addEventListener("click", function (e) {
            if (e.target === this) closeModal();
        });


        function saveUpdate() {
            const id = document.getElementById("editId").value;
            const name = document.getElementById("editName").value.trim();
            const email = document.getElementById("editEmail").value.trim();
            const phone = document.getElementById("editPhone").value.trim();
            const res = document.getElementById("modalResponse");

            if (!name || !email || !phone) {
                res.textContent = "All fields are required.";
                res.className = "error";
                return;
            }

            const saveBtn = document.getElementById("saveEditBtn");
            saveBtn.textContent = "Saving...";
            saveBtn.disabled = true;

            let formData = new FormData();
            formData.append("action", "update");
            formData.append("id", id);
            formData.append("name", name);
            formData.append("email", email);
            formData.append("phone", phone);

            fetch("action.php", { method: "POST", body: formData })
                .then(r => r.json())
                .then(data => {
                    saveBtn.textContent = "Save Changes";
                    saveBtn.disabled = false;
                    if (data.success) {
                        closeModal();
                        fetchData();
                    } else {
                        res.textContent = data.message;
                        res.className = "error";
                    }
                })
                .catch(() => {
                    saveBtn.textContent = "Save Changes";
                    saveBtn.disabled = false;
                    res.textContent = "Something went wrong.";
                    res.className = "error";
                });
        }

        function deleteUser(id) {
            if (!confirm("Are you sure you want to delete this record?")) return;

            let formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", id);

            fetch("action.php", { method: "POST", body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        fetchData();
                    } else {
                        alert("Delete failed: " + data.message);
                    }
                })
                .catch(() => alert("Something went wrong."));
        }

        // Fetch and display images
        function fetchImages() {
            let formData = new FormData();
            formData.append("action", "fetch");

            fetch("uploads/uploads.php", { method: "POST", body: formData })
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById("imageTableBody");
                    if (data.length > 0) {
                        tbody.innerHTML = "";
                        data.forEach(img => {
                            const tr = document.createElement("tr");
                            tr.innerHTML = `
                                <td>${img.id}</td>
                                <td><img src="uploads/uploads/${img.filename}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;" /></td>
                                <td>${img.title}</td>
                                <td>${img.filename}</td>
                                <td>${img.created_at}</td>
                                <td class="action-btns">
                                    <button class="btn-edit" onclick="openEditImageModal(${img.id}, '${img.title.replace(/'/g, "\\'").replace(/"/g, '&quot;')}', '${img.filename}')">Edit</button>
                                    <button class="btn-delete" onclick="deleteImage(${img.id})">Delete</button>
                                </td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6" class="empty-state">No images uploaded yet</td></tr>`;
                    }
                })
                .catch(() => {
                    document.getElementById("imageTableBody").innerHTML =
                        `<tr><td colspan="6" class="empty-state">Failed to load images</td></tr>`;
                });
        }

        // Open edit image modal
        function openEditImageModal(id, title, filename) {
            document.getElementById("editImageId").value = id;
            document.getElementById("editImageTitle").value = title;
            document.getElementById("currentImg").src = "uploads/uploads/" + filename;
            document.getElementById("editImage").value = "";
            document.getElementById("imageModalResponse").className = "";
            document.getElementById("imageModalResponse").textContent = "";
            document.getElementById("editImageModal").style.display = "flex";
        }

        // Close image modal
        function closeImageModal() {
            document.getElementById("editImageModal").style.display = "none";
        }

        // Click outside to close image modal
        document.getElementById("editImageModal").addEventListener("click", function (e) {
            if (e.target === this) closeImageModal();
        });

        // Save image update
        function saveImageUpdate() {
            const id = document.getElementById("editImageId").value;
            const title = document.getElementById("editImageTitle").value.trim();
            const imageFile = document.getElementById("editImage").files[0];
            const res = document.getElementById("imageModalResponse");

            if (!title) {
                res.textContent = "Title is required.";
                res.className = "error";
                return;
            }

            const saveBtn = document.getElementById("saveImageEditBtn");
            saveBtn.textContent = "Saving...";
            saveBtn.disabled = true;

            let formData = new FormData();
            formData.append("action", "update");
            formData.append("id", id);
            formData.append("title", title);

            if (imageFile) {
                formData.append("image", imageFile);
            }

            fetch("uploads/uploads.php", { method: "POST", body: formData })
                .then(r => r.json())
                .then(data => {
                    saveBtn.textContent = "Save Changes";
                    saveBtn.disabled = false;
                    if (data.success) {
                        closeImageModal();
                        fetchImages();
                    } else {
                        res.textContent = data.message;
                        res.className = "error";
                    }
                })
                .catch(() => {
                    saveBtn.textContent = "Save Changes";
                    saveBtn.disabled = false;
                    res.textContent = "Something went wrong.";
                    res.className = "error";
                });
        }

        // Delete image
        function deleteImage(id) {
            if (!confirm("Are you sure you want to delete this image?")) return;

            let formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", id);

            fetch("uploads/uploads.php", { method: "POST", body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        fetchImages();
                    } else {
                        alert("Delete failed: " + data.message);
                    }
                })
                .catch(() => alert("Something went wrong."));
        }

        // Initial load
        fetchData();
        fetchImages();
    </script>
</body>

</html>