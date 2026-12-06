<?php
$segment = service('uri')->getSegment(1);
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-success elevation-4">

    <!-- Brand Logo -->
    <a href="<?= base_url('dashboard') ?>" class="brand-link text-center">

        <div class="brand-logo-wrapper">
            <img
                src="<?= base_url('assets/images/csso.png') ?>"
                alt="CSSO Logo"
                class="brand-image-custom">
        </div>

        <div class="brand-info">

            <span class="brand-title">
                Plastic Mo,
                Points Mo
            </span>

            <span class="brand-subtitle">
                <h5>DBMS</h5>
            </span>

        </div>

    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <nav class="mt-3">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>"
                       class="nav-link <?= $segment == 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Students -->
                <li class="nav-item">
                    <a href="<?= base_url('students') ?>"
                       class="nav-link <?= $segment == 'students' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Students</p>
                    </a>
                </li>

                <!-- Transactions -->
                <li class="nav-item">
                    <a href="<?= base_url('transactions') ?>"
                       class="nav-link <?= $segment == 'transactions' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-recycle"></i>
                        <p>Transactions</p>
                    </a>
                </li>

                <!-- Fines -->
                <li class="nav-item">
                    <a href="<?= base_url('fines') ?>"
                       class="nav-link <?= $segment == 'fines' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-exclamation-circle"></i>
                        <p>Fines</p>
                    </a>
                </li>

                <!-- Student Fines -->
                <li class="nav-item">
                    <a href="<?= base_url('student-fines') ?>"
                       class="nav-link <?= $segment == 'student-fines' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>Student Fines</p>
                    </a>
                </li>

                <!-- Cleared Students -->
                <li class="nav-item">
                    <a href="<?= base_url('cleared-students') ?>"
                       class="nav-link <?= $segment == 'cleared-students' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-check"></i>
                        <p>Cleared Students</p>
                    </a>
                </li>

                <!-- Redemptions -->
                <li class="nav-item">
                    <a href="<?= base_url('redemptions') ?>"
                       class="nav-link <?= $segment == 'redemptions' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-gift"></i>
                        <p>Redemptions</p>
                    </a>
                </li>

                <!-- Admins -->
                <li class="nav-item">
                    <a href="<?= base_url('admins') ?>"
                       class="nav-link <?= $segment == 'admins' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Admins</p>
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>