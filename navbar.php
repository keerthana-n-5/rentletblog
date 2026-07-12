<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="fevicon-t.png" alt="Logo" width="40" height="40" class="me-2">
            <strong>RentLet Blog</strong>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="create.php">Create Post</a>
                </li>

                <?php if(isset($_SESSION['role']) && $_SESSION['role']=="admin"){ ?>

                <li class="nav-item">
                    <a class="nav-link" href="manage_users.php">
                        Manage Users
                    </a>
                </li>

                <?php } ?>

                <li class="nav-item">
                    <a class="nav-link" href="account.php">
                        My Account
                    </a>
                </li>

            </ul>

            <span class="navbar-text text-white me-3">

                Welcome,

                <strong>
                    <?php echo $_SESSION['username']; ?>
                </strong>

                (<?php echo ucfirst($_SESSION['role']); ?>)

            </span>

            <a href="logout.php" class="btn btn-light">
                Logout
            </a>

        </div>

    </div>
</nav>