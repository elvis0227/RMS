<?php include_once('header.php'); ?>  
<style>
    /* Modern Color Scheme */
    :root {
        --primary-color: #4f46e5;
        --secondary-color: #818cf8;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --background-color: #f3f4f6;
        --text-color: #1f2937;
    }

    main {
        background: var(--background-color);
        min-height: 100vh;
        padding: 2rem;
        animation: fadeIn 0.5s ease-out;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { transform: translateX(-20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* Title Styling */
    .mb-4 {
        color: var(--text-color);
        font-size: 2rem;
        font-weight: 600;
        position: relative;
        margin-bottom: 2rem !important;
    }

    .mb-4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 60px;
        height: 4px;
        background: var(--primary-color);
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    .mb-4:hover::after {
        width: 100px;
    }

    /* Search Form Styling */
    .form-inline {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        animation: slideIn 0.5s ease-out;
    }

    .form-control {
        width: 100%;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        padding-left: 2.5rem; /* Space for the search icon */
        transition: all 0.3s ease;
        position: relative;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        min-width: 120px;
    }

    .btn-primary:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    /* Table Styling */
    .table-striped {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .table-striped thead {
        background: var(--primary-color);
        color: white;
    }

    .table-striped th {
        padding: 1rem;
        font-weight: 500;
    }

    .table-striped tbody tr {
        transition: all 0.3s ease;
    }

    .table-striped tbody tr:hover {
        background-color: #f8fafc;
        transform: scale(1.01);
    }

    /* Button Styling */
    .btn-sm {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-sm.btn-primary {
        background: var(--primary-color);
    }

    .btn-sm.btn-danger {
        background: var(--danger-color);
    }

    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Pagination Styling */
    .pagination {
        margin-top: 2rem;
        justify-content: center;
        gap: 0.5rem;
    }

    .page-link {
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        color: var(--text-color);
        transition: all 0.3s ease;
    }

    .page-item.active .page-link {
        background: var(--primary-color);
    }

    .page-link:hover {
        background: var(--secondary-color);
        color: white;
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        main {
            padding: 1rem;
        }

        .form-inline {
            flex-direction: column;
            padding: 1rem;
        }

        .form-control {
            width: 100%;
        }

        .table-responsive {
            border-radius: 12px;
            overflow-x: auto;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }
    }

    /* Loading Animation */
    .loading {
        position: relative;
        opacity: 0.7;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 2rem;
        height: 2rem;
        border: 3px solid #f3f3f3;
        border-top: 3px solid var(--primary-color);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .alert {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 300px;
        z-index: 1050;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .alert-warning {
        background-color: #fff8e1;
        border-color: #ffd54f;
        color: #f57c00;
    }

    .alert-warning i {
        color: #f57c00;
    }

    .alert-success {
        background-color: #e8f5e9;
        border-color: #81c784;
        color: #2e7d32;
    }

    .alert.fade.show {
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .alert.fade {
        transition: opacity 0.3s linear;
    }

    .no-results {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
    }

    .no-results i {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 1rem;
        color: #9ca3af;
    }

    .no-results p {
        font-size: 1.1rem;
        margin: 0;
    }

    /* Add smooth transition for table rows */
    #owner-table tbody tr {
        transition: opacity 0.3s ease;
    }

    /* Optional: Add transition for the loading state */
    #owner-table.loading tbody {
        opacity: 0.5;
    }

    /* Add search icons inside the input fields */
    .form-group {
        position: relative;
    }

    .form-group::before {
        content: '\f002'; /* FontAwesome search icon */
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.875rem;
        pointer-events: none;
    }
</style>

<!-- Wrap table in responsive div -->
<main>
    <div>
        <h1 class="mb-4">Visitor System</h1>
        <p style="font-size: 1.2rem; color: var(--text-color); margin-bottom: 2rem;">
            Welcome, Admin!
        </p>
        
        <form id="search-form" class="form-inline mb-4">
            <input class="form-control" type="text" id="search-name" placeholder="Search by owner name">
            <input class="form-control" type="text" id="search-unit" placeholder="Search by unit">
        </form>
        <div class="table-responsive">
            <table id="owner-table" class="table table-striped">
                <thead>
                    <tr>
                        <th>Owner ID</th>
                        <th>Owner Name</th>
                        <th>Owner Email</th>
                        <th>Owner Phone</th>
                        <th>Owner Unit</th>
                        <th colspan='2'>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be inserted here by JavaScript -->
                </tbody>
            </table>
            <nav id="pagination" aria-label="Page navigation">
                <ul class="pagination">
                    <!-- Pagination links will be inserted here by JavaScript -->
                </ul>
            </nav>
        </div>
    </div>
</main>

<!-- Add Bootstrap required JS files in the correct order -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    let searchTimeout;
    
    // Initial load
    fetchOwners();
    
    // Real-time search on input
    $('#search-name, #search-unit').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetchOwners();
        }, 300);
    });
    
    $('#pagination').on('click', '.page-link', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        fetchOwners(page);
    });

    // Auto hide alerts
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('pwd_changed') === '1') {
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    } else {
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 3000);
    }
});

function fetchOwners(page = 1) {
    showLoading();
    let name = $('#search-name').val().trim();
    let unit = $('#search-unit').val().trim();
    
    $.ajax({
        url: 'search.php',
        method: 'GET',
        data: {
            name: name || '',
            unit: unit || '',
            page: page
        },
        dataType: 'json',
        success: function(response) {
            hideLoading();

            if (response.error) {
                alert('Error: ' + response.error);
                return;
            }

            let owners = response.owners;
            let totalPages = response.totalPages;

            let tableBody = '';
            if (owners.length === 0) {
                // Show "No results found" message
                tableBody = `<tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="no-results">
                            <i class="fas fa-search mb-3"></i>
                            <p>No results found</p>
                        </div>
                    </td>
                </tr>`;
            } else {
                owners.forEach(owner => {
                    tableBody += `<tr>
                        <td>${owner.id}</td>
                        <td>${owner.name}</td>
                        <td>${owner.email}</td>
                        <td>${owner.phone}</td>
                        <td>${owner.unit}</td>
                        <td><a href="edit_owner.php?id=${owner.id}" class="btn btn-sm btn-primary">Edit</a></td>
                        <td><a href="delete_owner.php?id=${owner.id}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this owner?')">Delete</a></td>
                    </tr>`;
                });
            }

            $('#owner-table tbody').html(tableBody);

            // Update pagination
            let pagination = '';
            for (let i = 1; i <= totalPages; i++) {
                pagination += `<li class="page-item ${i === page ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
            }
            $('#pagination .pagination').html(pagination);
        },
        error: function() {
            hideLoading();
            alert('Error loading data. Please try again later.');
        }
    });
}

function showLoading() {
    $('#owner-table').addClass('loading');
}

function hideLoading() {
    $('#owner-table').removeClass('loading');
}
</script>

<!-- Add this where you want to show notifications in owner.php -->
<?php if (isset($_GET['msg'])): ?>
    <div class="alert <?= isset($_GET['pwd_changed']) && $_GET['pwd_changed'] === '1' ? 'alert-warning' : 'alert-success' ?> alert-dismissible fade show">
        <div class="d-flex align-items-center">
            <i class="fas <?= isset($_GET['pwd_changed']) && $_GET['pwd_changed'] === '1' ? 'fa-key' : 'fa-check-circle' ?> mr-2"></i>
            <span><?php echo htmlspecialchars($_GET['msg']); ?></span>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>