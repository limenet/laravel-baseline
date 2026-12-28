import { type Node, type ParseError, parseTree } from 'jsonc-parser'

/** The document's root, or undefined when the source is not valid JSONC. */
export function parseJsonc(contents: string): Node | undefined {
    const errors: ParseError[] = []
    const root = parseTree(contents, errors, { allowTrailingComma: true })

    return errors.length === 0 ? root : undefined
}
