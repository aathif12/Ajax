<!doctype html>
<html>

<head>
    <title>AJAX PHP Form</title>
    <style>
        @import "style.css";
    </style>
</head>

<body>
    <!-- REGISTRATION CARD -->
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


        fetchData();
    </script>
</body>

</html>