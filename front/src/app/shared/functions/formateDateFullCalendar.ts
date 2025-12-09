export function formateDateTimePourFullCalendar(date: string) {
    return new Date(date).toISOString().replace('.000Z', '')
}
