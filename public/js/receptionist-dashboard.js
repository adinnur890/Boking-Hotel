/**
 * Receptionist Dashboard Real-time Management
 */
class ReceptionistDashboard {
    constructor() {
        this.refreshInterval = 30000; // 30 detik
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.startRealTimeUpdates();
        this.loadInitialData();
    }

    setupEventListeners() {
        // Check-in Manual
        document.getElementById('btn-manual-checkin')?.addEventListener('click', () => {
            this.showManualCheckinModal();
        });

        // Buat Reservasi Walk-in
        document.getElementById('btn-create-reservation')?.addEventListener('click', () => {
            this.showWalkInModal();
        });

        // Refresh buttons
        document.querySelectorAll('.btn-refresh').forEach(btn => {
            btn.addEventListener('click', () => this.refreshData());
        });
    }

    async loadInitialData() {
        await Promise.all([
            this.updateSummary(),
            this.updateRoomsData(),
            this.updateCommunications(),
            this.updateTodayCheckins(),
            this.updateTodayCheckouts()
        ]);
    }

    startRealTimeUpdates() {
        setInterval(() => {
            this.refreshData();
        }, this.refreshInterval);
    }

    async refreshData() {
        try {
            const response = await fetch('/api/receptionist/dashboard/realtime');
            const data = await response.json();
            
            this.updateSummaryCards(data.summary);
            this.updateRoomsGrid(data.rooms);
            this.updateCommunicationsPanel(data.communications);
        } catch (error) {
            console.error('Error refreshing data:', error);
        }
    }

    updateSummaryCards(summary) {
        // Update summary cards
        document.getElementById('today-checkins').textContent = summary.today_checkins;
        document.getElementById('completed-checkins').textContent = summary.completed_checkins;
        document.getElementById('today-checkouts').textContent = summary.today_checkouts;
        document.getElementById('completed-checkouts').textContent = summary.completed_checkouts;
        
        document.getElementById('occupied-rooms').textContent = summary.occupied_rooms;
        document.getElementById('available-rooms').textContent = summary.available_rooms;
        document.getElementById('reserved-rooms').textContent = summary.reserved_rooms;
        
        document.getElementById('occupancy-rate').textContent = summary.occupancy_rate + '%';
        document.getElementById('today-revenue').textContent = 'Rp ' + this.formatNumber(summary.today_revenue);
        document.getElementById('pending-communications').textContent = summary.pending_communications;
    }

    updateRoomsGrid(rooms) {
        const container = document.getElementById('rooms-grid');
        if (!container) return;

        container.innerHTML = rooms.map(room => `
            <div class="room-card ${this.getRoomStatusClass(room.status)}" data-room-id="${room.id}">
                <div class="room-header">
                    <span class="room-number">${room.no_kamar}</span>
                    <span class="room-status">${room.status_text}</span>
                </div>
                <div class="room-info">
                    <div class="room-type">${room.tipe_kamar}</div>
                    <div class="room-price">${room.harga}</div>
                    ${room.current_guest ? `
                        <div class="current-guest">
                            <strong>${room.current_guest}</strong>
                            <small>Checkout: ${room.checkout_date}</small>
                        </div>
                    ` : ''}
                </div>
                <div class="room-actions">
                    ${this.getRoomActions(room)}
                </div>
            </div>
        `).join('');
    }

    getRoomStatusClass(status) {
        const statusClasses = {
            'tersedia': 'available',
            'terisi': 'occupied',
            'dipesan': 'reserved',
            'maintenance': 'maintenance'
        };
        return statusClasses[status] || 'unknown';
    }

    getRoomActions(room) {
        switch (room.status) {
            case 'tersedia':
                return `<button class="btn btn-sm btn-primary" onclick="dashboard.bookRoom(${room.id})">Book</button>`;
            case 'dipesan':
                return `<button class="btn btn-sm btn-success" onclick="dashboard.checkinRoom('${room.kode_booking}')">Check-in</button>`;
            case 'terisi':
                return `<button class="btn btn-sm btn-warning" onclick="dashboard.checkoutRoom('${room.kode_booking}')">Check-out</button>`;
            default:
                return '';
        }
    }

    updateCommunicationsPanel(communications) {
        const container = document.getElementById('communications-list');
        if (!container) return;

        container.innerHTML = communications.map(comm => `
            <div class="communication-item ${comm.status}" data-comm-id="${comm.id}">
                <div class="comm-header">
                    <span class="comm-type">${comm.type_icon} ${comm.type.toUpperCase()}</span>
                    <span class="comm-time">${this.formatTime(comm.created_at)}</span>
                </div>
                <div class="comm-content">
                    <strong>Kamar ${comm.reservasi.kamar.no_kamar}</strong>
                    <p>${comm.message}</p>
                </div>
                <div class="comm-actions">
                    <button class="btn btn-sm btn-primary" onclick="dashboard.respondToCommunication(${comm.id})">
                        Respond
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Modal Functions
    showManualCheckinModal() {
        // Load pending reservations
        fetch('/api/receptionist/quick/pending-reservations')
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('reservasi-select');
                select.innerHTML = data.data.map(res => 
                    `<option value="${res.id}">${res.kode_booking} - ${res.nama_pemesan} - Kamar ${res.kamar.no_kamar}</option>`
                ).join('');
                
                $('#manualCheckinModal').modal('show');
            });
    }

    showWalkInModal() {
        // Load available rooms
        fetch('/api/receptionist/quick/available-rooms')
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('kamar-select');
                select.innerHTML = data.data.map(room => 
                    `<option value="${room.id}">${room.no_kamar} - ${room.tipe} - ${room.harga}</option>`
                ).join('');
                
                $('#walkInModal').modal('show');
            });
    }

    // Action Functions
    async checkinRoom(kodeBooking) {
        try {
            const reservasi = await this.findReservasiByKode(kodeBooking);
            const response = await fetch('/api/receptionist/checkin/manual', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    reservasi_id: reservasi.id,
                    catatan: 'Check-in dari dashboard'
                })
            });

            const result = await response.json();
            if (result.success) {
                this.showNotification('Check-in berhasil!', 'success');
                this.refreshData();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            this.showNotification('Terjadi kesalahan', 'error');
        }
    }

    async checkoutRoom(kodeBooking) {
        try {
            const reservasi = await this.findReservasiByKode(kodeBooking);
            const response = await fetch('/api/receptionist/checkin/checkout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    reservasi_id: reservasi.id
                })
            });

            const result = await response.json();
            if (result.success) {
                this.showNotification('Check-out berhasil!', 'success');
                this.refreshData();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            this.showNotification('Terjadi kesalahan', 'error');
        }
    }

    // Utility Functions
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    formatTime(datetime) {
        return new Date(datetime).toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    showNotification(message, type = 'info') {
        // Implement your notification system
        console.log(`${type.toUpperCase()}: ${message}`);
    }

    async findReservasiByKode(kodeBooking) {
        // Implementation to find reservasi by kode booking
        const response = await fetch(`/api/reservasi/by-kode/${kodeBooking}`);
        return await response.json();
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.dashboard = new ReceptionistDashboard();
});