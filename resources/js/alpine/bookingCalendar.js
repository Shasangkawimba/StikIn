export default (unitId) => {
    const today = new Date();
    const getLocalStr = (d) => `${d.getFullYear()}-${(d.getMonth()+1).toString().padStart(2,'0')}-${d.getDate().toString().padStart(2,'0')}`;
    
    const minDateStr = getLocalStr(today);
    
    const maxDate = new Date(today);
    maxDate.setDate(maxDate.getDate() + 7);
    const maxDateStr = getLocalStr(maxDate);

    return {
        selectedDate: minDateStr,
        formattedDate: '',
        selectedTime: null,
        times: [],
        isLoading: true,
        minDate: minDateStr,
        maxDate: maxDateStr,
        
        init() {
        this.updateFormattedDate();
        this.fetchAvailability();
        
        // Watch for date changes
        this.$watch('selectedDate', (val) => {
            // Ensure within bounds
            if (val < this.minDate) this.selectedDate = this.minDate;
            if (val > this.maxDate) this.selectedDate = this.maxDate;
            
            this.updateFormattedDate();
            this.fetchAvailability();
            this.selectedTime = null;
        });
    },

    updateFormattedDate() {
        const dateObj = new Date(this.selectedDate);
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        this.formattedDate = dateObj.toLocaleDateString('id-ID', options);
    },
    
    async fetchAvailability() {
        this.isLoading = true;
        try {
            const response = await fetch(`/api/availability/${unitId}?date=${this.selectedDate}`);
            const data = await response.json();
            const bookedHours = data.booked_hours || [];
            
            // Generate time slots from 10:00 to 21:00 (tutup 22:00)
            const slots = [];
            for (let i = 10; i <= 21; i++) {
                const label = `${i.toString().padStart(2, '0')}:00`;
                slots.push({
                    label: label,
                    available: !bookedHours.includes(label)
                });
            }
            this.times = slots;
        } catch (error) {
            console.error('Error fetching availability:', error);
            // Fallback to all available if error
            this.times = Array.from({length: 12}, (_, i) => ({
                label: `${(i + 10).toString().padStart(2, '0')}:00`,
                available: true
            }));
        } finally {
            this.isLoading = false;
        }
    },
    
    selectTime(time) {
        if (!this.isLoading) {
            this.selectedTime = time;
        }
    },

    nextDay() {
        const date = new Date(this.selectedDate);
        date.setDate(date.getDate() + 1);
        const newDateStr = getLocalStr(date);
        if (newDateStr <= this.maxDate) {
            this.selectedDate = newDateStr;
        }
    },

    prevDay() {
        const date = new Date(this.selectedDate);
        date.setDate(date.getDate() - 1);
        const newDateStr = getLocalStr(date);
        if (newDateStr >= this.minDate) {
            this.selectedDate = newDateStr;
        }
    }
    };
};
