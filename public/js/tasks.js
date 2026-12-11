console.log("tasks.js loaded");

const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/tasks/${id}/delete`, {
            headers: { "X-Requested-With": "XMLHttpRequest" },
        });

        if (!response.ok) {
            throw new Error("Could not load content");
        }

        modalBody.innerHTML = await response.text();
    } catch {
        modalBody.textContent = "Failed to load content";
    }
}

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": token,
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        modal.classList.remove("open");
        loadTasks(Number(pagination.dataset.currentPage));
    } catch (error) {
        console.error(error);
        alert("Could not delete the task. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

document.addEventListener("click", (event) => {
    if (event.target.closest(".modal-close, [data-modal-close]") || event.target === modal) {
        modal.classList.remove("open");
    }
});

window.openDeleteModal = openDeleteModal;
window.confirmDelete = confirmDelete;

const searchInput = document.getElementById("task-search");
const pagination = document.getElementById("task-pagination");
let searchTimeoutId;
let searchController = null;

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(() => loadTasks(1), 300);
});

pagination.addEventListener("click", (event) => {
    const button = event.target.closest("button[data-page]");

    if (button && !button.disabled) {
        loadTasks(Number(button.dataset.page));
    }
});

async function loadTasks(page) {
    searchController?.abort();
    searchController = new AbortController();

    const params = new URLSearchParams({
        search: searchInput.value,
        page: String(page),
    });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: searchController.signal,
        });

        if (!response.ok) {
            throw new Error("Could not load tasks");
        }

        renderTasks(await response.json());
    } catch (error) {
        if (error.name !== "AbortError") {
            console.error("Could not load tasks.");
        }
    }
}

function renderTasks(result) {
    const tbody = document.querySelector("table tbody");
    tbody.replaceChildren();

    if (result.data.length === 0) {
        const row = document.createElement("tr");
        row.innerHTML = '<td colspan="4"><div class="empty-state"><h3>No tasks found</h3><p>Try a different search term.</p></div></td>';
        tbody.appendChild(row);
    } else {
        result.data.forEach((task) => {
            const row = document.createElement("tr");
            const statusLabel = formatStatus(task.status);
            const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";

            row.innerHTML = `
                <td><strong>${escapeHtml(task.title)}</strong></td>
                <td><span class="badge badge-${escapeHtml(task.status)}">${escapeHtml(statusLabel)}</span></td>
                <td>${escapeHtml(dueDate)}</td>
                <td><div class="actions">
                    <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                    <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                    <button type="button" class="btn btn-danger" data-id="${task.id}" onclick="openDeleteModal(this)">Delete</button>
                </div></td>`;
            tbody.appendChild(row);
        });
    }

    pagination.dataset.currentPage = String(result.current_page);
    pagination.dataset.lastPage = String(result.last_page);
    pagination.querySelector("[data-page]").dataset.page = String(Math.max(1, result.current_page - 1));
    pagination.querySelector("[data-page]").disabled = result.current_page <= 1;
    const nextButton = pagination.querySelectorAll("[data-page]")[1];
    nextButton.dataset.page = String(Math.min(result.last_page, result.current_page + 1));
    nextButton.disabled = result.current_page >= result.last_page;
    document.getElementById("pagination-summary").textContent = `Page ${result.current_page} of ${result.last_page}`;
}

function formatStatus(status) {
    const text = status.replace(/_/g, " ");
    return text.charAt(0).toUpperCase() + text.slice(1);
}

function formatDate(dateString) {
    return new Date(`${dateString}T00:00:00`).toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

function escapeHtml(value) {
    const element = document.createElement("div");
    element.textContent = value ?? "";
    return element.innerHTML;
}
