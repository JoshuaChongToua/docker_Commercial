export function formateDateToPatchInputDateTime(date: string) {
    return date.replace(":00+00:00", "")
}
