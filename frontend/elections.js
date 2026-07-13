// Global state
let isEditingId = null;
let deleteTargetId = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    loadElections();
    
    // Form submission
    document.getElementById('electionForm').addEventListener('submit', handleFormSubmit);
    
    // Set minimum start_date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').setAttribute('min', today);
    document.getElementById('end_date').setAttribute('min', today);
});

// Load all elections
function loadElections() {
    const loadingState = document.getElementById('loadingState');
    const emptyState = document.getElementById('emptyState');
    const table = document.getElementById('electionsTable');
    const tbody = document.getElementById('electionsList');

    loadingState.style.display = 'block';
    table.style.display = 'none';
    emptyState.style.display = 'none';

    fetch('../API/get_elections.php')
        .then(response => response.json())
        .then(data => {
            loadingState.style.display = 'none';
            
            if (!data.success) {
                showAlert('Error loading elections: ' + data.message, 'error');
                return;
            }

            tbody.innerHTML = '';

            if (data.data.length === 0) {
                emptyState.style.display = 'block';
                return;
            }

            table.style.display = 'table';

            data.data.forEach(election => {
                const row = document.createElement('tr');
                const statusClass = election.status === 'active' ? 'status-active' : 'status-inactive';
                const statusText = election.status.charAt(0).toUpperCase() + election.status.slice(1);
                
                row.innerHTML = `
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;">${election.id}</td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;"><strong>${escapeHtml(election.title)}</strong></td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;">${formatDate(election.start_date)}</td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;">${formatDate(election.end_date)}</td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;"><span class="status-badge ${statusClass}">${statusText}</span></td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;">${formatDateTime(election.created_at)}</td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #555;">
                        <div class="action-buttons">
                            <button class="btn btn-warning" onclick="editElection(${election.id})">Edit</button>
                            <button class="btn btn-danger" onclick="openDeleteModal(${election.id})">Delete</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => {
            loadingState.style.display = 'none';
            console.error('Error:', error);
            showAlert('Failed to load elections. Please try again.', 'error');
        });
}

// Handle form submission (Add or Update)
function handleFormSubmit(e) {
    e.preventDefault();

    const title = document.getElementById('title').value.trim();
    const start_date = document.getElementById('start_date').value;
    const end_date = document.getElementById('end_date').value;
    const status = document.getElementById('status').value;

    // Validation
    if (!title || !start_date || !end_date) {
        showAlert('All fields are required', 'error');
        return;
    }

    if (new Date(start_date) > new Date(end_date)) {
        showAlert('Start date must be before end date', 'error');
        return;
    }

    const endpoint = isEditingId ? '../API/update_election.php' : '../API/add_election.php';
    
    const formData = new FormData();
    formData.append('title', title);
    formData.append('start_date', start_date);
    formData.append('end_date', end_date);
    formData.append('status', status);
    
    if (isEditingId) {
        formData.append('id', isEditingId);
    }

    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const action = isEditingId ? 'updated' : 'added';
                showAlert(`Election ${action} successfully!`, 'success');
                resetForm();
                loadElections();
            } else {
                showAlert('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Failed to save election. Please try again.', 'error');
        });
}

// Edit election - Load data into form
function editElection(id) {
    fetch('../API/get_elections.php')
        .then(response => response.json())
        .then(data => {
            if (!data.success) return;
            
            const election = data.data.find(e => e.id == id);
            if (!election) {
                showAlert('Election not found', 'error');
                return;
            }

            // Populate form
            document.getElementById('title').value = election.title;
            document.getElementById('start_date').value = election.start_date;
            document.getElementById('end_date').value = election.end_date;
            document.getElementById('status').value = election.status;

            // Update form for edit mode
            isEditingId = id;
            document.getElementById('formTitle').textContent = 'Edit Election';
            document.getElementById('submitBtn').textContent = 'Update Election';
            document.getElementById('resetBtn').style.display = 'inline-block';

            // Scroll to form
            document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Failed to load election details', 'error');
        });
}

// Reset form to add mode
function resetForm() {
    isEditingId = null;
    document.getElementById('electionForm').reset();
    document.getElementById('formTitle').textContent = 'Add New Election';
    document.getElementById('submitBtn').textContent = 'Add Election';
    document.getElementById('resetBtn').style.display = 'none';
}

// Open delete confirmation modal
function openDeleteModal(id) {
    deleteTargetId = id;
    document.getElementById('deleteModal').style.display = 'block';
}

// Close delete modal
function closeDeleteModal() {
    deleteTargetId = null;
    document.getElementById('deleteModal').style.display = 'none';
}

// Confirm and delete election
function confirmDelete() {
    if (!deleteTargetId) return;

    const formData = new FormData();
    formData.append('id', deleteTargetId);

    fetch('../API/delete_election.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            closeDeleteModal();
            if (data.success) {
                showAlert('Election deleted successfully!', 'success');
                loadElections();
            } else {
                showAlert('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            closeDeleteModal();
            showAlert('Failed to delete election. Please try again.', 'error');
        });
}

// Show alert message
function showAlert(message, type) {
    const alert = document.getElementById('alert');
    alert.textContent = message;
    alert.className = `alert alert-${type}`;
    alert.style.display = 'block';

    // Auto-hide after 5 seconds
    setTimeout(() => {
        alert.style.display = 'none';
    }, 5000);
}

// Utility function to format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Utility function to format date and time
function formatDateTime(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Logout function
function Logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = '../API/logout.php';
    }
}

// Close modal when clicking outside
window.onclick = function (event) {
    const deleteModal = document.getElementById('deleteModal');
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
};
