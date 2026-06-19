$(document).ready(function() {
    // Initialize state
    const state = {
        activeTab: 'transactions',
        balance: 0,
        transactions: [],
        withdrawals: [],
        filteredTransactions: [],
        filteredWithdrawals: [],
        transactionFilter: { type: 'all', date: 'all' },
        pagination: {
            transactions: { currentPage: 1, itemsPerPage: 5, totalPages: 1 },
            withdrawals: { currentPage: 1, itemsPerPage: 5, totalPages: 1 }
        }
    };

    // Initialize wallet page
    function initWalletPage() {
        // Set up event listeners
        $('.wallet-tab').on('click', function() {
            handleTabChange($(this).data('tab'));
        });

        $('#transactionType, #transactionDate').on('change', function() {
            handleTransactionFilterChange($(this).attr('id').replace('transaction', '').toLowerCase(), $(this).val());
        });

        $('#topUpBtn').on('click', () => openModal($('#topUpModal')));
        $('#withdrawBtn').on('click', () => openModal($('#withdrawModal'))); 

        $('input[name="withdrawMethod"]').on('change', function() {
            $('#bankInfo, #upiInfo').addClass('hidden');
            $(this).val() === 'bankTransfer' ? $('#bankInfo').removeClass('hidden') : $('#upiInfo').removeClass('hidden');
        });

        // Load data (replace with real data fetch)
        loadWalletData();
        initTabs();
    }

    // Load wallet data
    function loadWalletData() {
        // Replace with real data fetch

        Promise.all([
            db.collection('users').doc(firebaseUid).get(),
            db.collection('wallet_transaction')
              .where('userId', '==', firebaseUid)
              .orderBy('createdDate', 'desc')
              .get(),
            db.collection('withdrawal_history')
            .where('userId', '==', firebaseUid)
              .orderBy('createdDate', 'desc')
              .get()
        ]).then(([userSnapshot, transactionsSnapshot,withdrawalSnapShot]) => {
            const userData = userSnapshot.data();
        
            state.balance = userData.walletAmount || 0;
            updateBalanceDisplay();
            
            // Process transactions
            state.transactions = [];
            state.withdrawals = [];
            
            transactionsSnapshot.forEach(doc => {
                const data = doc.data();
                const transaction = {
                    id: doc.id,
                    isCredit: data.isCredit,
                    amount: data.amount,
                    title: data.note || '',
                    type: data.isCredit ? "credit" : "debit",
                    timestamp: data.createdDate.toDate().toISOString()
                };
                state.transactions.push(transaction);
            });
            withdrawalSnapShot.forEach(doc => {
                const data = doc.data();
                state.withdrawals.push({
                    id: doc.id,
                    amount: data.amount,
                    method: data.withdrawMethod || 'Bank Transfer',
                    note: data.note || '',
                    status: data.paymentStatus || 'completed',
                    timestamp: data.createdDate.toDate().toISOString()
                });
            });
            applyFilters();
            renderData();
        }).catch(error => {
            console.error("Error fetching data:", error);
            // Fallback to empty state
            renderEmptyStates();
        });
    }

    // Update balance display
    function updateBalanceDisplay() {
        $('#walletBalance').text(formatCurrency(state.balance));
        $('#withdrawAmount').attr('max', state.balance);
    }

    // Apply filters
    function applyFilters() {
        const now = new Date();
        const thisMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        const lastMonth = new Date(now.getFullYear(), now.getMonth() - 1, 1);
        const thisYear = new Date(now.getFullYear(), 0, 1);

        // Filter transactions
        state.filteredTransactions = state.transactions.filter(t => {
            const typeMatch = state.transactionFilter.type === 'all' || t.type === state.transactionFilter.type;
            const dateMatch = state.transactionFilter.date === 'all' || filterByDate(new Date(t.timestamp));
            return typeMatch && dateMatch;
        }).sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp)); 

        // Filter withdrawals
        state.filteredWithdrawals = [...state.withdrawals].sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));

        // Update pagination
        updatePagination();
        
        function filterByDate(date) {
            switch (state.transactionFilter.date) {
                case 'thisMonth': return date >= thisMonth;
                case 'lastMonth': return date >= lastMonth && date < thisMonth;
                case 'thisYear': return date >= thisYear;
                default: return true;
            }
        }
    }

    // Render all data
    function renderData() {
        renderTransactions();
        renderWithdrawals();
        updatePagination();
    }

    // Render transactions
    function renderTransactions() {
        const $list = $('#transactionsList').empty();
        const { currentPage, itemsPerPage } = state.pagination.transactions;
        const pageData = state.filteredTransactions.slice((currentPage - 1) * itemsPerPage, currentPage * itemsPerPage);

        if (pageData.length === 0) {
            $list.html(emptyStateHTML('transactions'));
            return;
        }

        pageData.forEach(t => {
            $list.append(`
                <div class="transaction-item">
                    <div class="transaction-icon ${t.type}">
                        ${t.isCredit ? upIcon : downIcon}
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">${t.title}</div>
                        <div class="transaction-date">${utils.formatDate(t.timestamp, {dateFormat: 'medium', timeFormat: 'short'})}</div>
                    </div>
                    <div class="transaction-amount ${t.type}">
                        ${t.isCredit ? '+' : '-'} ${formatCurrency(t.amount)}
                    </div>
                </div>
            `);
        });
    }

    // Render withdrawals
    function renderWithdrawals() {
    const $list = $('#withdrawalsList').empty();
    const { currentPage, itemsPerPage } = state.pagination.withdrawals;
    const pageData = state.filteredWithdrawals.slice((currentPage - 1) * itemsPerPage, currentPage * itemsPerPage);

    if (pageData.length === 0) {
        $list.html(emptyStateHTML('withdrawals'));
        return;
    }

    pageData.forEach(w => {
        const statusClass = getStatusClass(w.status);
        const withdrawalTitle = typeof lang !== 'undefined' && lang.withdrawal_prefix 
            ? `${lang.withdrawal_prefix} - ${w.method}` 
            : `Withdrawal - ${w.method}`;
        
        $list.append(`
            <div class="transaction-item">
                <div class="transaction-icon debit">${downIcon}</div>
                <div class="transaction-details">
                    <div class="transaction-title">${withdrawalTitle}</div>
                    <div class="transaction-date">
                        ${utils.formatDate(w.timestamp, {dateFormat: 'medium', timeFormat: 'short'})} • ${w.note}
                        <span class="${statusClass}"> • ${utils.capitalizeWords(w.status)}</span>
                    </div>
                </div>
                <div class="transaction-amount debit">- ${formatCurrency(w.amount)}</div>
            </div>
        `);
    });
    }

    // Helper functions
    const upIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>';
    const downIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg>';

    function emptyStateHTML(type) {
    const title = type === 'transactions' 
        ? (typeof lang !== 'undefined' && lang.no_transactions ? lang.no_transactions : 'No transactions')
        : (typeof lang !== 'undefined' && lang.no_withdrawals ? lang.no_withdrawals : 'No withdrawals');
    
    const description = type === 'transactions'
        ? (typeof lang !== 'undefined' && lang.no_transactions_message ? lang.no_transactions_message : 'You don\'t have any transactions yet or there are no transactions matching your filter.')
        : (typeof lang !== 'undefined' && lang.no_withdrawals_message ? lang.no_withdrawals_message : 'You haven\'t made any withdrawals yet.');
    
    return `
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
            </div>
            <h3 class="empty-state-title">${title}</h3>
            <p class="empty-state-description">${description}</p>
        </div>
    `;
    }

    function getStatusClass(status) {
        return {
            completed: 'text-success',
            pending: 'text-warning',
            failed: 'text-error'
        }[status] || '';
    }

    function renderEmptyStates() {
        $('#transactionsList').html(emptyStateHTML('transactions'));
        $('#withdrawalsList').html(emptyStateHTML('withdrawals'));
    }

    // Update pagination
    function updatePagination() {
        updatePaginationFor('transactions');
        updatePaginationFor('withdrawals');
    }

   function updatePaginationFor(type) {
    const $pagination = $(`#${type}Pagination`);
    if (!$pagination.length) return;

    const items = type === 'transactions' ? state.filteredTransactions : state.filteredWithdrawals;
    const { currentPage, itemsPerPage } = state.pagination[type];
    
    // Calculate total pages based on actual items
    const totalItems = items.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
    
    // Update the state with correct total pages
    state.pagination[type].totalPages = totalPages;
    
    // Hide pagination completely if there are no items or only one page
    if (totalItems === 0 || totalPages === 1) {
        $pagination.addClass('hidden');
        return;
    }
    
    $pagination.removeClass('hidden');
    
    const $prev = $pagination.find('[data-page="prev"]');
    const $next = $pagination.find('[data-page="next"]');
    const $pages = $(`#${type}Pages`).empty();

    $prev.prop('disabled', currentPage === 1);
    $next.prop('disabled', currentPage === totalPages);

    if (totalPages <= 5) {
        for (let i = 1; i <= totalPages; i++) {
            $pages.append(`<button class="pagination-page ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`);
        }
    } else {
        const pagesToShow = [1];
        if (currentPage > 2) pagesToShow.push('...');
        if (currentPage !== 1 && currentPage !== totalPages) pagesToShow.push(currentPage);
        if (currentPage < totalPages - 1) pagesToShow.push('...');
        pagesToShow.push(totalPages);

        pagesToShow.forEach(page => {
            $pages.append(page === '...' 
                ? '<span class="pagination-ellipsis">...</span>'
                : `<button class="pagination-page ${page === currentPage ? 'active' : ''}" data-page="${page}">${page}</button>`);
        });
    }

    $pages.find('.pagination-page').on('click', function() {
        handlePageChange(type, parseInt($(this).data('page')));
    });
}

    // Event handlers
    function handleTabChange(tabName) {
        state.activeTab = tabName;
        $('.wallet-tab').removeClass('active').filter(`[data-tab="${tabName}"]`).addClass('active');
        $('#transactionsContent, #withdrawalsContent').addClass('hidden');
        $(`#${tabName}Content`).removeClass('hidden');
    }

    function handleTransactionFilterChange(filterType, value) {
        state.transactionFilter[filterType] = value;
        state.pagination.transactions.currentPage = 1;
        applyFilters();
        renderTransactions();
    }

    function handlePageChange(type, direction) {
        const pagination = state.pagination[type];
        
        if (direction === 'prev') pagination.currentPage--;
        else if (direction === 'next') pagination.currentPage++;
        else if (typeof direction === 'number') pagination.currentPage = direction;
        
        if (type === 'transactions') renderTransactions();
        else renderWithdrawals();
        
        updatePagination();
    }

    function initTabs() {
        handleTabChange(state.activeTab);
    }

    // Initialize the page
    initWalletPage();
});