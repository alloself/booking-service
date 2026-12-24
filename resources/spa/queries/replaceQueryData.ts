import type { EntryKey, QueryCache } from '@pinia/colada'

export const replaceQueryData = <TData>(queryCache: QueryCache, key: EntryKey, data: TData): void => {
    queryCache.cancelQueries({ key, exact: true })
    queryCache.setQueryData(key, data)
}
