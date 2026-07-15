export default () => ({
    duration: 1,
    pricePerHour: 0,
    
    init(price) {
        this.pricePerHour = price;
    },
    
    get totalPrice() {
        return this.duration * this.pricePerHour;
    },
    
    get formattedTotal() {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' })
            .format(this.totalPrice)
            .replace(',00', '');
    }
});
