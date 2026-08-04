const sidebar = document.querySelector('#sidebar');
const sidebarBackdrop = document.querySelector('#sidebar-backdrop');
const openSidebarButton = document.querySelector('[data-sidebar-open]');
const closeSidebarButton = document.querySelector('[data-sidebar-close]');

function setSidebarVisibility(isVisible) {
    sidebar?.classList.toggle('-translate-x-full', !isVisible);
    sidebarBackdrop?.classList.toggle('hidden', !isVisible);
    document.body.classList.toggle('overflow-hidden', isVisible);
}

openSidebarButton?.addEventListener('click', () => setSidebarVisibility(true));
closeSidebarButton?.addEventListener('click', () => setSidebarVisibility(false));
sidebarBackdrop?.addEventListener('click', () => setSidebarVisibility(false));

window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebarVisibility(false);
    }
});

const categorySelect = document.querySelector('#waste-category');
const weightInput = document.querySelector('#waste-weight');
const priceOutput = document.querySelector('#price-per-kg');
const subtotalOutput = document.querySelector('#line-subtotal');
const addTransactionButton = document.querySelector('[data-add-transaction]');
const resetTransactionButton = document.querySelector('[data-reset-transaction]');
const emptySummary = document.querySelector('[data-empty-summary]');
const summaryList = document.querySelector('[data-summary-list]');
const transactionItemsInput = document.querySelector('[data-transaction-items]');
const totalWeightOutput = document.querySelector('[data-total-weight]');
const grandTotalOutput = document.querySelector('[data-grand-total]');
const saveTransactionButton = document.querySelector('[data-save-transaction]');
const formFeedback = document.querySelector('[data-form-feedback]');
const transactionCustomerSearch = document.querySelector('#customer-search');
const transactionCustomerId = document.querySelector('#transaction-customer-id');
const selectedCustomerName = document.querySelector('[data-selected-customer-name]');
const selectedCustomerCode = document.querySelector('[data-selected-customer-code]');
const selectedCustomerBalance = document.querySelector('[data-selected-customer-balance]');

if (categorySelect && weightInput) {
    const items = [];
    const formatCurrency = (value) => `Rp ${new Intl.NumberFormat('id-ID').format(value)}`;
    const customerOptions = [...document.querySelectorAll('#transaction-customers option')];

    function syncSelectedCustomer() {
        const selected = customerOptions.find((option) => option.value === transactionCustomerSearch?.value.trim());

        if (!selected) {
            if (transactionCustomerId) transactionCustomerId.value = '';
            if (selectedCustomerName) selectedCustomerName.textContent = 'Nasabah tidak ditemukan';
            if (selectedCustomerCode) selectedCustomerCode.textContent = '-';
            if (selectedCustomerBalance) selectedCustomerBalance.textContent = 'Rp 0';
            return;
        }

        transactionCustomerId.value = selected.dataset.customerId;
        selectedCustomerName.textContent = selected.dataset.customerName;
        selectedCustomerCode.textContent = selected.value;
        selectedCustomerBalance.textContent = formatCurrency(Number(selected.dataset.customerBalance || 0));
    }

    function getCurrentItem() {
        const option = categorySelect.selectedOptions[0];
        const price = Number(option?.dataset.price || 0);
        const weight = Number(weightInput.value || 0);

        return { wasteTypeId: option?.value || '', label: option?.dataset.label || '', price, weight, subtotal: price * weight };
    }

    function updateLinePreview() {
        const item = getCurrentItem();
        priceOutput.textContent = `${formatCurrency(item.price)} /Kg`;
        subtotalOutput.textContent = formatCurrency(item.subtotal);
        addTransactionButton.disabled = !item.label || item.weight <= 0;
    }

    function renderSummary() {
        const totalWeight = items.reduce((sum, item) => sum + item.weight, 0);
        const grandTotal = items.reduce((sum, item) => sum + item.subtotal, 0);

        emptySummary.classList.toggle('hidden', items.length > 0);
        summaryList.classList.toggle('hidden', items.length === 0);
        summaryList.innerHTML = items.map((item, index) => `
            <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-green-100 text-green-700">♻</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-slate-800">${item.label}</p>
                    <p class="mt-1 text-[10px] text-slate-500">${item.weight.toFixed(1)} Kg × ${formatCurrency(item.price)}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-green-700">${formatCurrency(item.subtotal)}</p>
                    <button type="button" data-remove-item="${index}" class="mt-1 text-[10px] font-semibold text-red-500 hover:text-red-700">Hapus</button>
                </div>
            </div>
        `).join('');
        transactionItemsInput.innerHTML = items.map((item, index) => `
            <input type="hidden" name="items[${index}][waste_type_id]" value="${item.wasteTypeId}">
            <input type="hidden" name="items[${index}][weight]" value="${item.weight}">
        `).join('');
        totalWeightOutput.textContent = `${totalWeight.toFixed(1)} Kg`;
        grandTotalOutput.textContent = formatCurrency(grandTotal);
        saveTransactionButton.disabled = items.length === 0;
    }

    categorySelect.addEventListener('change', updateLinePreview);
    weightInput.addEventListener('input', updateLinePreview);
    transactionCustomerSearch?.addEventListener('input', syncSelectedCustomer);
    summaryList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-item]');
        if (!removeButton) return;
        items.splice(Number(removeButton.dataset.removeItem), 1);
        renderSummary();
    });
    addTransactionButton.addEventListener('click', () => {
        const item = getCurrentItem();
        if (!item.label || item.weight <= 0) {
            formFeedback.textContent = 'Pilih kategori dan masukkan berat sampah terlebih dahulu.';
            return;
        }
        items.push(item);
        formFeedback.textContent = '';
        categorySelect.value = '';
        weightInput.value = '0';
        updateLinePreview();
        renderSummary();
    });
    resetTransactionButton.addEventListener('click', () => {
        items.splice(0, items.length);
        categorySelect.value = '';
        weightInput.value = '0';
        formFeedback.textContent = '';
        updateLinePreview();
        renderSummary();
    });

    updateLinePreview();
    renderSummary();
}

const passwordInput = document.querySelector('#password');
const passwordToggle = document.querySelector('[data-toggle-password]');
const loginForm = document.querySelector('#login-form');
const loginFeedback = document.querySelector('[data-login-feedback]');

passwordToggle?.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    passwordToggle.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});

loginForm?.addEventListener('submit', (event) => {
    if (loginForm.getAttribute('action')) return;
    event.preventDefault();
    loginFeedback.textContent = 'Form siap disambungkan ke autentikasi backend.';
});

const customerSearch = document.querySelector('[data-customer-search]');
const customerStatus = document.querySelector('[data-customer-status]');

if (customerSearch && customerStatus) {
    const customerRows = [...document.querySelectorAll('[data-customer-row]')];

    function filterCustomers() {
        const search = customerSearch.value.trim().toLowerCase();
        const status = customerStatus.value;

        customerRows.forEach((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(search);
            const matchesStatus = !status || row.dataset.status === status;
            row.classList.toggle('hidden', !matchesSearch || !matchesStatus);
        });
    }

    customerSearch.addEventListener('input', filterCustomers);
    customerStatus.addEventListener('change', filterCustomers);
}

const wasteSearch = document.querySelector('[data-waste-search]');
const wasteStatus = document.querySelector('[data-waste-status]');
const wasteDialog = document.querySelector('[data-waste-dialog]');
const openWasteFormButton = document.querySelector('[data-open-waste-form]');
const closeWasteFormButtons = document.querySelectorAll('[data-close-waste-form]');
const wasteForm = document.querySelector('[data-waste-form]');
const wasteFeedback = document.querySelector('[data-waste-feedback]');

if (wasteSearch && wasteStatus) {
    const wasteRows = [...document.querySelectorAll('[data-waste-row]')];
    const filterWaste = () => {
        const search = wasteSearch.value.trim().toLowerCase();
        const status = wasteStatus.value;
        wasteRows.forEach((row) => row.classList.toggle('hidden', !row.textContent.toLowerCase().includes(search) || Boolean(status && row.dataset.status !== status)));
    };
    wasteSearch.addEventListener('input', filterWaste);
    wasteStatus.addEventListener('change', filterWaste);
}

openWasteFormButton?.addEventListener('click', () => wasteDialog?.showModal());
closeWasteFormButtons.forEach((button) => button.addEventListener('click', () => wasteDialog?.close()));
wasteDialog?.addEventListener('click', (event) => {
    if (event.target === wasteDialog) wasteDialog.close();
});
wasteForm?.addEventListener('submit', (event) => {
    if (wasteForm.getAttribute('action')) return;
    event.preventDefault();
    wasteFeedback.textContent = 'Data jenis sampah siap disimpan ke backend.';
});

const cashDialog = document.querySelector('[data-cash-dialog]');
const openCashFormButton = document.querySelector('[data-open-cash-form]');
const closeCashFormButtons = document.querySelectorAll('[data-close-cash-form]');

function openCashDialog() {
    if (!cashDialog) return;
    if (typeof cashDialog.showModal === 'function') {
        cashDialog.showModal();
        return;
    }
    cashDialog.setAttribute('open', '');
}

function closeCashDialog() {
    if (!cashDialog) return;
    if (typeof cashDialog.close === 'function') {
        cashDialog.close();
        return;
    }
    cashDialog.removeAttribute('open');
}

openCashFormButton?.addEventListener('click', openCashDialog);
closeCashFormButtons.forEach((button) => button.addEventListener('click', closeCashDialog));
cashDialog?.addEventListener('click', (event) => {
    if (event.target === cashDialog) closeCashDialog();
});

const historySearch = document.querySelector('[data-history-search]');
const historyStatus = document.querySelector('[data-history-status]');

if (historySearch && historyStatus) {
    const historyRows = [...document.querySelectorAll('[data-history-row]')];
    const filterHistory = () => {
        const search = historySearch.value.trim().toLowerCase();
        const status = historyStatus.value;
        historyRows.forEach((row) => row.classList.toggle('hidden', !row.textContent.toLowerCase().includes(search) || Boolean(status && row.dataset.status !== status)));
    };
    historySearch.addEventListener('input', filterHistory);
    historyStatus.addEventListener('change', filterHistory);
}

const userSearch = document.querySelector('[data-user-search]');
const userStatus = document.querySelector('[data-user-status]');
const userDialog = document.querySelector('[data-user-dialog]');
const openUserFormButton = document.querySelector('[data-open-user-form]');
const closeUserFormButtons = document.querySelectorAll('[data-close-user-form]');
const userForm = document.querySelector('[data-user-form]');
const userFeedback = document.querySelector('[data-user-feedback]');

if (userSearch && userStatus) {
    const userRows = [...document.querySelectorAll('[data-user-row]')];
    const filterUsers = () => {
        const search = userSearch.value.trim().toLowerCase();
        const status = userStatus.value;
        userRows.forEach((row) => row.classList.toggle('hidden', !row.textContent.toLowerCase().includes(search) || Boolean(status && row.dataset.status !== status)));
    };
    userSearch.addEventListener('input', filterUsers);
    userStatus.addEventListener('change', filterUsers);
}

openUserFormButton?.addEventListener('click', () => userDialog?.showModal());
closeUserFormButtons.forEach((button) => button.addEventListener('click', () => userDialog?.close()));
userDialog?.addEventListener('click', (event) => {
    if (event.target === userDialog) userDialog.close();
});
userForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    userFeedback.textContent = 'Pengguna siap disimpan ke backend.';
});

const passwordDialog = document.querySelector('[data-password-dialog]');
const openPasswordFormButton = document.querySelector('[data-open-password-form]');
const closePasswordFormButtons = document.querySelectorAll('[data-close-password-form]');
const passwordForm = document.querySelector('[data-password-form]');
const passwordFeedback = document.querySelector('[data-password-feedback]');

function openPasswordDialog() {
    if (!passwordDialog) return;
    if (typeof passwordDialog.showModal === 'function') {
        passwordDialog.showModal();
        return;
    }
    passwordDialog.setAttribute('open', '');
}

function closePasswordDialog() {
    if (!passwordDialog) return;
    if (typeof passwordDialog.close === 'function') {
        passwordDialog.close();
        return;
    }
    passwordDialog.removeAttribute('open');
}

openPasswordFormButton?.addEventListener('click', openPasswordDialog);
closePasswordFormButtons.forEach((button) => button.addEventListener('click', closePasswordDialog));
passwordDialog?.addEventListener('click', (event) => {
    if (event.target === passwordDialog) closePasswordDialog();
});
passwordForm?.addEventListener('submit', (event) => {
    if (passwordForm.getAttribute('action')) return;
    event.preventDefault();
    const newPassword = document.querySelector('#new-password').value;
    const confirmation = document.querySelector('#confirm-password').value;
    if (newPassword !== confirmation) {
        passwordFeedback.className = 'min-h-4 text-xs font-semibold text-red-600';
        passwordFeedback.textContent = 'Konfirmasi kata sandi belum sama.';
        return;
    }
    passwordFeedback.className = 'min-h-4 text-xs font-semibold text-green-700';
    passwordFeedback.textContent = 'Kata sandi siap diperbarui ke backend.';
});

const settingsTabs = [...document.querySelectorAll('[data-settings-tab]')];
const updateSettingsTab = () => {
    const activeHash = window.location.hash || '#profil';
    settingsTabs.forEach((tab) => {
        const isActive = tab.getAttribute('href') === activeHash;
        tab.classList.toggle('bg-green-50', isActive);
        tab.classList.toggle('text-green-800', isActive);
        tab.classList.toggle('font-bold', isActive);
        tab.classList.toggle('text-slate-600', !isActive);
        tab.classList.toggle('font-semibold', !isActive);
    });
};
window.addEventListener('hashchange', updateSettingsTab);
updateSettingsTab();

const uiToast = document.querySelector('[data-ui-toast]');
let toastTimeout;

function showUiToast(message) {
    if (!uiToast) return;
    uiToast.textContent = message;
    uiToast.classList.remove('translate-y-3', 'opacity-0');
    uiToast.classList.add('translate-y-0', 'opacity-100');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        uiToast.classList.add('translate-y-3', 'opacity-0');
        uiToast.classList.remove('translate-y-0', 'opacity-100');
    }, 2200);
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href="#"]');
    if (link) {
        event.preventDefault();
        showUiToast('Tautan ini siap disambungkan ke halaman terkait.');
        return;
    }

    const button = event.target.closest('button');
    if (!button || button.type === 'submit' || button.closest('dialog') || button.getAttributeNames().some((name) => name.startsWith('data-')) || button.hasAttribute('onclick')) return;
    showUiToast('Aksi ini siap disambungkan ke backend.');
});

const customerDialog = document.querySelector('[data-customer-dialog]');
const openCustomerFormButton = document.querySelector('[data-open-customer-form]');
const closeCustomerFormButtons = document.querySelectorAll('[data-close-customer-form]');
const customerForm = document.querySelector('[data-customer-form]');
const customerFormFeedback = document.querySelector('[data-customer-form-feedback]');

openCustomerFormButton?.addEventListener('click', () => customerDialog?.showModal());
closeCustomerFormButtons.forEach((button) => button.addEventListener('click', () => customerDialog?.close()));
customerDialog?.addEventListener('click', (event) => {
    if (event.target === customerDialog) customerDialog.close();
});
customerForm?.addEventListener('submit', (event) => {
    if (customerForm.getAttribute('action')) return;
    event.preventDefault();
    customerFormFeedback.textContent = 'Data nasabah siap disimpan ke backend.';
});
