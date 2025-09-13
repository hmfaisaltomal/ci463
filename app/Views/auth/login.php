<!DOCTYPE html>
<!-- Defines the document type as HTML5 -->
<html lang="en">
<!-- Root HTML element with language set to English -->

<head>
    <meta charset="UTF-8">
    <!-- Sets character encoding to UTF-8 for proper text rendering -->

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Ensures proper scaling and responsiveness on mobile devices -->

    <title>Login Page</title>
    <!-- Title displayed in the browser tab -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('bootstrapv5.3.8/css/bootstrap.min.css') ?>">  
    <!-- Links to the Bootstrap CSS file for styling -->

    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="<?= base_url('bootstrapv5.3.8/css/bootstrap-icons.min.css') ?>">   
    <!-- Links to Bootstrap Icons CSS for using icons like user, lock, eye -->
</head>

<body class="bg-light">
<!-- Body with light background color -->

    <div class="container d-flex align-items-center justify-content-center vh-100">
    <!-- Bootstrap container that centers the content vertically and horizontally using flex; full viewport height -->

        <div class="col-md-4">
        <!-- Column width 4 for medium screens; keeps form compact -->

            <div class="card shadow-lg rounded-4">
            <!-- Bootstrap card with shadow and rounded corners -->

                <div class="card-body p-4">
                <!-- Card body with padding -->

                    <h3 class="card-title text-center mb-4">Login</h3>
                    <!-- Card title, centered, with bottom margin -->

                    <!-- Flash error message -->
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger text-center">
                        <!-- Bootstrap alert for error messages, centered -->
                            <?= session()->getFlashdata('error') ?>
                            <!-- Display flashdata error from CodeIgniter session -->
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="post" action="<?= site_url('loginPost') ?>">
                    <!-- Form using POST method, submitting to 'loginPost' URL -->

                        <!-- Username Field -->
                        <div class="mb-3">
                        <!-- Bootstrap margin bottom -->

                            <label for="username" class="form-label">Username</label>
                            <!-- Label for username input -->

                            <div class="input-group">
                            <!-- Bootstrap input group to include icon and input field -->

                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <!-- Bootstrap icon for user inside input group -->

                                <input type="text" 
                                       class="form-control" 
                                       id="username" 
                                       name="username" 
                                       placeholder="Enter username" 
                                       required>
                                <!-- Text input for username with placeholder and required attribute -->

                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <!-- Label for password input -->

                            <div class="input-group">
                            <!-- Input group for password + lock icon + toggle eye icon -->

                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <!-- Lock icon -->

                                <input type="password" 
                                       class="form-control" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Enter password" 
                                       required>
                                <!-- Password input field -->

                                <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                    <i class="bi bi-eye"></i>
                                    <!-- Eye icon to toggle show/hide password -->
                                </span>

                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                        <!-- Makes button full width -->

                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                            <!-- Login button with Bootstrap primary styling -->

                        </div>
                    </form>

                    <!-- Links for Forgot Password and Register -->
                    <div class="text-center mt-3">
                        <a href="#"><i class="bi bi-key-fill"></i> Forgot password?</a> 
                        <!-- Forgot password link with key icon -->
                        |
                        <a href="#"><i class="bi bi-person-plus-fill"></i> Register</a>
                        <!-- Register link with person-plus icon -->
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('bootstrapv5.3.8/js/bootstrap.bundle.min.js')?>"></script>
    <!-- Includes Bootstrap JavaScript bundle for interactive components -->

    <!-- Show/Hide Password Script -->
    <script>
        // Select the eye icon span for toggling password visibility
        const togglePassword = document.querySelector("#togglePassword");

        // Select the password input field
        const password = document.querySelector("#password");

        // Add click event to toggle password visibility
        togglePassword.addEventListener("click", function () {

            // Check current type and toggle between 'password' and 'text'
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            // Toggle eye icon between open eye and slashed eye
            this.innerHTML = type === "password" 
                ? '<i class="bi bi-eye"></i>' 
                : '<i class="bi bi-eye-slash"></i>';
        });
    </script>

</body>
</html>
