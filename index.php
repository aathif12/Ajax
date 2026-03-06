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
    <!-- TABLE CARD -->
    <div class="card">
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
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr>
                    <td colspan="5" class="empty-state">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>


    <script>
        document
            .getElementById("userForm")
            .addEventListener("submit", function (e) {
                e.preventDefault();

                const btn = document.getElementById("submitBtn");
                const response = document.getElementById("response");

                btn.textContent = "Submitting...";
                btn.classList.add("loading");
                response.className = "";
                response.style.display = "none";

                let formData = new FormData(this);
                formData.append("action", "save");

                fetch("action.php", {
                    method: "POST",
                    body: formData,
                })
                    .then((res) => res.text())
                    .then((data) => {
                        response.innerHTML = data;
                        response.className = "success";
                        btn.textContent = "Submit";
                        btn.classList.remove("loading");
                    })
                    .catch(() => {
                        response.innerHTML = "Something went wrong. Please try again.";
                        response.className = "error";
                        btn.textContent = "Submit";
                        btn.classList.remove("loading");
                    });
            });

        function fetchData() {
            let formData = new FormData();
            formData.append("action", "fetch");
            fetch("action.php", { method: "POST", body: formData }
            ).then(res => res.json()).then(data => {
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
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = `<tr><td colspan="5" class="empty-state">No data found</td></tr>`;
                }
            });
        }

        fetchData();
    </script>
</body>

</html>