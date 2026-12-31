import { parseJsonc } from './jsonc.js'

interface Member {
    key: string
    start: number
    end: number
}

/**
 * The order of a JSON object's top-level keys.
 *
 * Sorting moves each `"key": value` as text and leaves the separators where they
 * are. Re-encoding the document would expand the short arrays Biome keeps on one
 * line, and `biome ci` would then reject the file.
 *
 * Mirrors Limenet\LaravelBaseline\Support\JsonKeyOrder.
 */
export class JsonKeyOrder {
    private constructor(
        readonly source: string,
        private readonly members: Member[],
    ) {}

    /** Undefined when the source is not a JSON object. */
    static parse(source: string): JsonKeyOrder | undefined {
        // parseJsonc also reads comments, which npm does not accept.
        try {
            JSON.parse(source)
        } catch {
            return undefined
        }

        const root = parseJsonc(source)

        if (root?.type !== 'object') {
            return undefined
        }

        return new JsonKeyOrder(
            source,
            (root.children ?? []).map((property) => ({
                key: String(property.children?.[0]?.value),
                start: property.offset,
                end: property.offset + property.length,
            })),
        )
    }

    keys(): string[] {
        return this.members.map((member) => member.key)
    }

    duplicates(): string[] {
        const keys = this.keys()

        return [...new Set(keys.filter((key, index) => keys.indexOf(key) !== index))]
    }

    /**
     * The document with its top-level keys in the given order. Keys the order
     * does not list follow alphabetically, those starting with "_" last — what
     * Biome's useSortedPackageJson does.
     */
    sorted(order: string[]): JsonKeyOrder {
        const rank = (key: string): number => {
            const position = order.indexOf(key)

            return position === -1 ? order.length + (key.startsWith('_') ? 1 : 0) : position
        }

        const sorted = [...this.members].sort(
            (a, b) => rank(a.key) - rank(b.key) || (a.key < b.key ? -1 : a.key > b.key ? 1 : 0),
        )

        let source = ''
        let offset = 0

        const members = this.members.map((member, slot) => {
            const moved = sorted[slot] ?? member

            source += this.source.slice(offset, member.start)
            const start = source.length
            source += this.source.slice(moved.start, moved.end)
            offset = member.end

            return { key: moved.key, start, end: source.length }
        })

        return new JsonKeyOrder(source + this.source.slice(offset), members)
    }
}
