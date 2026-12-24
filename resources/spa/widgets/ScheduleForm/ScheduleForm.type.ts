export interface IDayInterval {
    starts_at: string
    ends_at: string
}

export interface IScheduleDay {
    weekday: number
    isWorking: boolean
    intervals: IDayInterval[]
}
