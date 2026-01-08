function deviceManager(initialDevices) {
    return {
        devices: initialDevices.data.map(device => ({ ...device, created_at_formatted: new Date(device.created_at).toLocaleString('en-GB') })) || [],
        paginationLinks: initialDevices.links ? initialDevices.links.map(link => {
            const label = isNaN(link.label) ? link.label.replace('&laquo;', '«').replace('&raquo;', '»') : link.label;
            return `<a href="${link.url || '#'}"
                           class="text-sm ${ link.active ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100 text-gray-800'} font-semibold py-2 px-4 ${ link.url ? '' : 'opacity-50 cursor-not-allowed'}"
                           @click.prevent="fetchDevices(link.url)"
                           ${!link.url ? 'disabled' : ''} >${label}</a>`;
        }).join('') : '',
        showNotification: false,
        notificationUid: '',
        notificationDeviceId: null,
        formData: {
            battery_brand: '',
            capacity: '',
            voltage: '',
            car_license_plate: ''
        },

        fetchDevices(url) {
            if (!url) return;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    this.devices = data.data.map(device => ({ ...device, created_at_formatted: new Date(device.created_at).toLocaleString('en-GB') }));
                    this.paginationLinks = data.links.map(link => {
                        const label = isNaN(link.label) ? link.label.replace('&laquo;', '«').replace('&raquo;', '»') : link.label;
                        return `<a href="${link.url || '#'}"
                                       class="text-sm ${ link.active ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100 text-gray-800'} font-semibold py-2 px-4 ${ link.url ? '' : 'opacity-50 cursor-not-allowed'}"
                                       @click.prevent="fetchDevices(link.url)"
                                       ${!link.url ? 'disabled' : ''} >${label}</a>`;
                    }).join('');
                });
        },

        saveDeviceDetails() {
            fetch(`/admin/devices/${this.notificationDeviceId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.formData)
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw err;
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    const index = this.devices.findIndex(d => d.id === this.notificationDeviceId);
                    if (index !== -1) {
                        this.devices[index] = { ...data.data, created_at_formatted: new Date(data.data.created_at).toLocaleString('en-GB') };
                    }
                    this.showNotification = false;
                    this.resetForm();
                })
                .catch(error => {
                    console.error('There has been a problem with your fetch operation:', error);
                    alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' + (error.message || 'Unknown error'));
                });
        },

        resetForm() {
            this.formData = {
                battery_brand: '',
                capacity: '',
                voltage: '',
                car_license_plate: ''
            };
        },

        confirmDelete(event) {
            if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?')) {
                event.target.submit();
            }
        },

        init() {
            setInterval(() => {
                let latestId = this.devices.length > 0 ? this.devices[0].id : 0;
                fetch(`/admin/devices/latest?since=${latestId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.data && Array.isArray(data.data) && data.data.length > 0) {
                            const currentIds = new Set(this.devices.map(d => d.id));
                            const newDevices = data.data.filter(d => !currentIds.has(d.id));
                            if (newDevices.length > 0) {
                                this.devices.unshift(...newDevices.map(device => ({ ...device, created_at_formatted: new Date(device.created_at).toLocaleString('en-GB') })));

                                this.notificationUid = newDevices[0].uid;
                                this.notificationDeviceId = newDevices[0].id;
                                this.resetForm();
                                this.showNotification = true;
                            }
                        }
                    });
            }, 5000);
        }
    };
}
