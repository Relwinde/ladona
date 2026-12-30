{{--
    Browser side of the paid orders notifications (see PaidOrdersNotifications):
    toast, short beep and system notification for each order announced by the poll.
    Registered on alpine:init, before Livewire starts Alpine at the end of the page.
--}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('paidOrdersNotifier', () => ({
            toasts: [],
            canAskPermission: 'Notification' in window && Notification.permission === 'default',

            askPermission() {
                Notification.requestPermission().then(() => {
                    this.canAskPermission = Notification.permission === 'default';
                });
            },

            receive(orders) {
                if (!orders || !orders.length) return;

                orders.forEach((order) => {
                    this.toast(order);
                    this.systemNotification(order);
                });
                this.beep();
            },

            toast(order) {
                const key = order.id + '-' + Date.now();
                this.toasts.push({ ...order, key });
                setTimeout(() => this.dismiss(key), 8000);
            },

            dismiss(key) {
                this.toasts = this.toasts.filter((toast) => toast.key !== key);
            },

            // Two short tones made with the Web Audio API. The browser may keep it silent
            // until the page has been clicked once: nothing to do about it.
            beep() {
                try {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContext) return;

                    const ctx = new AudioContext();
                    [[880, 0], [1320, 0.18]].forEach(([frequency, at]) => {
                        const oscillator = ctx.createOscillator();
                        const gain = ctx.createGain();
                        const start = ctx.currentTime + at;

                        oscillator.type = 'sine';
                        oscillator.frequency.value = frequency;
                        gain.gain.setValueAtTime(0.0001, start);
                        gain.gain.exponentialRampToValueAtTime(0.3, start + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.16);
                        oscillator.connect(gain).connect(ctx.destination);
                        oscillator.start(start);
                        oscillator.stop(start + 0.17);
                    });
                    setTimeout(() => ctx.close(), 600);
                } catch (e) {}
            },

            // The tag keeps a single notification when several admin tabs are open.
            systemNotification(order) {
                if (!('Notification' in window) || Notification.permission !== 'granted') return;

                try {
                    const notification = new Notification('Commande payée : ' + order.reference, {
                        body: order.customer_name + ' · ' + order.total,
                        tag: 'order-paid-' + order.id,
                        icon: @js(asset('assets/img/icon.jpg')),
                    });
                    notification.onclick = () => {
                        window.focus();
                        window.location.href = order.url;
                        notification.close();
                    };
                } catch (e) {
                    // e.g. mobile browsers, which only allow them from a service worker.
                }
            },
        }));
    });
</script>
