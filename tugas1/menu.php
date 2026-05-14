<div class="row mb-3">
    <div class="col-12">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">MyWeb</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php?page=home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=about">About Me</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=contact">Contact Me</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">My Studies</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=level">Level</a></li>
                        <li><a class="dropdown-item" href="index.php?page=studies">Studies</a></li>
                    </ul>
                </li>
            </ul>
            <div class="navbar-nav">
                <?php if(isset($_SESSION['user'])): ?>
                    <span class="nav-link text-white me-2">
                        <i class="bi bi-person"></i> <?= $_SESSION['user'] ?> (<?= $_SESSION['role'] ?>)
                    </span>
                    <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="index.php?page=login">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
    </div>
</div>