document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const driverId = new URLSearchParams(window.location.search).get('id');
    const API_URL = 'admin_api_driver_profile.php';
    const DOC_API_URL = 'admin_api_documents.php'; 

    if (!driverId) {
        window.location.href = 'admin_drivers.php';
        return;
    }

    async function fetchProfileData() {
        try {
            const response = await fetch(`${API_URL}?id=${driverId}`);
            const result = await response.json();
            if (result.status === 'success') {
                renderProfile(result.data.driver_info);
                renderChecklist(result.data.document_checklist);
            }
        } catch (error) {
            console.error("Failed to load profile data:", error);
        }
    }

    function renderProfile(info) {
        document.getElementById('driver-name').textContent = `${info.user_firstname} ${info.user_lastname}`;
        document.getElementById('driver-email').textContent = info.user_email;
        document.getElementById('driver-phone').textContent = info.user_phone || 'N/A';
        document.getElementById('driver-vehicle').textContent = `${info.user_vehiclemodel || 'N/A'} - ${info.user_vehiclenum || 'N/A'}`;
        document.getElementById('driver-license-num').textContent = info.user_licensenum || 'N/A';
    }

    function renderChecklist(checklist) {
        const checklistUl = document.getElementById('document-checklist');
        const documentListTbody = document.getElementById('uploaded-documents-list');
        checklistUl.innerHTML = '';
        documentListTbody.innerHTML = '';

        checklist.forEach(item => {
            let statusIcon, statusText, statusClass;

            if (item.doc_id === null) {
                statusIcon = 'fa-times-circle text-danger';
                statusText = 'Missing';
                statusClass = 'list-group-item-danger';
            } else if (item.verification_status === 'pending') {
                statusIcon = 'fa-clock text-warning';
                statusText = 'Pending Review';
                statusClass = 'list-group-item-warning';
            } else if (item.verification_status === 'approved') {
                statusIcon = 'fa-check-circle text-success';
                statusText = 'Approved';
                statusClass = 'list-group-item-success';
            } else { // rejected
                statusIcon = 'fa-exclamation-circle text-danger';
                statusText = 'Rejected';
                statusClass = 'list-group-item-danger';
            }
            
            // Render the checklist item
            checklistUl.innerHTML += `<li class="list-group-item d-flex justify-content-between align-items-center ${statusClass}"><i class="fas ${statusIcon} me-2"></i> ${item.doc_name} <span>${statusText}</span></li>`;

            // If the document was uploaded, add it to the table on the right
            if (item.doc_id) {
                const row = document.createElement('tr');
                row.id = `doc-row-${item.doc_id}`;
                row.innerHTML = `
                    <td>${item.doc_name}</td>
                    <td><span class="badge bg-${statusClass.split('-').pop()}">${statusText}</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-info" onclick="viewDocument('${item.file_path}')"><i class="fas fa-eye"></i> View</button>
                    </td>
                `;
                documentListTbody.appendChild(row);
            }
        });
    }

    fetchProfileData();
});