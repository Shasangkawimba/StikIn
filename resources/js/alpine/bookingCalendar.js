export default () => ({
    selectedDate: new Date().toISOString().split('T')[0],
    formattedDate: 'Hari Ini, 15 Juli 2026',
    selectedTime: null,
    times: [
        { label: '10:00', available: true },
        { label: '11:00', available: true },
        { label: '12:00', available: false }, 
        { label: '13:00', available: true },
        { label: '14:00', available: true },
        { label: '15:00', available: false }, 
        { label: '16:00', available: true },
        { label: '17:00', available: true },
        { label: '18:00', available: true },
        { label: '19:00', available: true },
        { label: '20:00', available: true },
        { label: '21:00', available: true },
    ],
    
    selectTime(time) {
        this.selectedTime = time;
    }
});
