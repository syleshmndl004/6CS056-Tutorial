console.log("tasks.js loaded");

const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.remove("hidden");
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
        modal.classList.add("hidden");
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
        modal.classList.add("hidden");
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
    if (result.current_page > result.last_page) {
        loadTasks(result.last_page);
        return;
    }

    const taskGrid = document.getElementById("task-grid");
    taskGrid.replaceChildren();

    if (result.data.length === 0) {
        const emptyState = document.createElement("div");
        emptyState.className = "col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center";
        emptyState.innerHTML = '<h2 class="text-lg font-semibold text-slate-800">No tasks found</h2><p class="mt-1 text-sm text-slate-500">Create your first task or try a different search term.</p>';
        taskGrid.appendChild(emptyState);
    } else {
        result.data.forEach((task) => {
            const card = document.createElement("article");
            const statusLabel = formatStatus(task.status);
            const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";
            const statusClasses = {
                pending: "bg-amber-100 text-amber-800",
                in_progress: "bg-blue-100 text-blue-800",
                completed: "bg-green-100 text-green-800",
            }[task.status] ?? "bg-slate-100 text-slate-700";

            card.className = "flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md";
            card.innerHTML = `
                <div class="flex items-start justify-between gap-4">
                    <h2 class="line-clamp-2 text-lg font-semibold text-slate-900">${escapeHtml(task.title)}</h2>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ${statusClasses}">${escapeHtml(statusLabel)}</span>
                </div>
                <p class="mt-3 line-clamp-3 min-h-18 text-sm leading-6 text-slate-600">${escapeHtml(task.description || "No description provided.")}</p>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm"><span class="font-medium text-slate-500">Due date</span><span class="ml-2 text-slate-700">${escapeHtml(dueDate)}</span></div>
                <div class="mt-auto flex flex-wrap gap-2 pt-5">
                    <a href="/tasks/${task.id}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View</a>
                    <a href="/tasks/${task.id}/edit" class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">Edit</a>
                    <button type="button" class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100" data-id="${task.id}" onclick="openDeleteModal(this)">Delete</button>
                </div>`;
            taskGrid.appendChild(card);
        });
    }

    pagination.dataset.currentPage = String(result.current_page);
    pagination.dataset.lastPage = String(result.last_page);
    const [previousButton, nextButton] = pagination.querySelectorAll("[data-page]");
    previousButton.dataset.page = String(Math.max(1, result.current_page - 1));
    previousButton.disabled = result.current_page <= 1;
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
