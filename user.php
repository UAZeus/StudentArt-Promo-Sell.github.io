<?php
require_once 'header.php';

?>


<html>
    <head>
        <link href="css/table.css" rel="stylesheet">
    </head>
    <body>
        <!-- ✅ Main Content -->
        <div class="container gap">
            <div >
                <h2>⋆⭒˚.⋆🪐 ⋆⭒˚.⋆USER ACCOUNTS⋆⭒˚.⋆🪐 ⋆⭒˚.⋆</h2>

                <div class="d-flex justify-content-end mb-4">
                    <a href="adduser.php" class="btn btn-add astyle">
                        <i class="bi bi-plus-circle"></i> Add User
                    </a>
                </div>
                            </br>

                <div class="table-responsive">
                    <table id="example" class="table table-hover align-middle ">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>USERNAME</th>
                                <th>PASSWORD</th>
                                <th>USERTYPE</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                                        <td>177013</td>
                                        <td>Saki</td>
                                        <td>Henshin</td>
                                        <td>...</td>
                                        <td class="action-icons">
                                            <a href="edituser.php" class="edit" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="updateuser.php" class="delete" title="Delete" onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <tr><td colspan="5" class="text-center text-muted">No users found.</td></tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php require_once("footer.php"); ?>

        <!-- ✅ Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    </body>
</html>
