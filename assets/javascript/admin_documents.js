document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const API_URL = 'admin_api_documents.php';
    const documentsTableBody = document.getElementById('documents-table-body');
    const tabs = document.querySelectorAll('#doc-tabs .nav-link');
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    let currentStatus = 'pending';

    // --- Main Function to Fetch and Render Documents ---
    async function fetchDocuments(status) {
        documentsTableBody.innerHTML = '<tr><td colspan="4" class="text-center p-5"><div class="spinner-border text-primary"></div></td></tr>';
        try {
            // This is a GET request, so it does not need a CSRF token.
            const response = await fetch(`${API_URL}?action=get_documents&status=${status}`);
            const result = await response.json();
            if (result.status === 'success') {
                renderDocuments(result.data);
            } else {
                documentsTableBody.innerHTML = `<tr><td colspan="4" class="text-center text-danger p-5">${result.message}</td></tr>`;
            }
        } catch (error) {
            console.error(error);
            documentsTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-danger p-5">Failed to load data.</td></tr>';
        }
    }

    // --- Function to Build the HTML Table ---
    function renderDocuments(documents) {
        documentsTableBody.innerHTML = '';
        if (documents.length === 0) {
            documentsTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted p-5">No documents in this category.</td></tr>';
            return;
        }
        documents.forEach(doc => {
            const row = document.createElement('tr');
            row.id = `doc-row-${doc.doc_id}`;
            const uploadDate = new Date(doc.upload_date).toLocaleDateString('en-GB');
            
            let actionButtons = '';
            if (currentStatus === 'pending') {
                actionButtons = `
                    <button class="btn btn-sm btn-action-approve" onclick="window.updateStatus(${doc.doc_id}, 'approved')"><i class="fas fa-check"></i> Approve</button>
                    <button class="btn btn-sm btn-action-reject" onclick="window.updateStatus(${doc.doc_id}, 'rejected')"><i class="fas fa-times"></i> Reject</button>`;
            }

            row.innerHTML = `
                <td><a href="admin_driver_profile.php?id=${doc.driver_id}" class="fw-bold text-decoration-none">${doc.user_firstname} ${doc.user_lastname}</a></td>
                <td>${doc.document_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</td>
                <td>${uploadDate}</td>
                <td class="text-end">
                    <div class="btn-group">
                        <button class="btn btn-sm btn-info" onclick="window.viewDocument('${doc.file_path}')"><i class="fas fa-eye"></i> View</button>
                        ${actionButtons}
                    </div>
                </td>
            `;
            documentsTableBody.appendChild(row);
        });
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function(event) {
            event.preventDefault();
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentStatus = this.getAttribute('data-status');
            fetchDocuments(currentStatus);
        });
    });

    // --- Action Functions (attached to window for onclick access) ---
    window.viewDocument = function(filePath) {
        document.getElementById('documentImage').src = `view_document.php?file=${encodeURIComponent(filePath)}`;
        imageModal.show();
    };

    window.updateStatus = async function(docId, newStatus) {
        try {
            // *** SECURITY: This fetch request now sends the CSRF token in its headers ***
            const response = await fetch(`${API_URL}?action=update_document_status`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken // Sending the token here
                },
                body: JSON.stringify({ doc_id: docId, new_status: newStatus })
            });
            const result = await response.json();
            if (result.status === 'success') {
                document.getElementById(`doc-row-${docId}`).remove();
            } else {
                alert(`Error: ${result.message}`); // Show error from server, e.g., "Invalid security token"
            }
        } catch (error) {
            alert('An unexpected error occurred.');
            console.error(error);
        }
    };
    
    // --- Initial Load ---
    fetchDocuments('pending');
});