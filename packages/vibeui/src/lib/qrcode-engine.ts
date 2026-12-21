/**
 * Standalone ISO/IEC 18004 QR Code matrix generator in strict TypeScript.
 * Adapted directly from Vibe UI's zero-dependency qrcode engine.
 */

export type QrErrorLevel = 'L' | 'M' | 'Q' | 'H';

const PAD0 = 0xec;
const PAD1 = 0x11;

const ERROR_LEVELS: Record<QrErrorLevel, number> = {
    L: 1,
    M: 0,
    Q: 3,
    H: 2,
};

const RS_BLOCK_TABLE: number[][] = [
    [1, 26, 19], [1, 26, 16], [1, 26, 13], [1, 26, 9],
    [1, 44, 34], [1, 44, 28], [1, 44, 22], [1, 44, 16],
    [1, 70, 55], [1, 70, 44], [2, 35, 17], [2, 35, 13],
    [1, 100, 80], [2, 50, 32], [2, 50, 24], [4, 25, 9],
    [1, 134, 108], [2, 67, 43], [2, 33, 15, 2, 34, 16], [2, 33, 11, 2, 34, 12],
    [2, 86, 68], [4, 43, 27], [4, 43, 19], [4, 43, 15],
    [2, 98, 78], [4, 49, 31], [2, 32, 14, 4, 33, 15], [4, 39, 13, 1, 40, 14],
    [2, 121, 97], [2, 60, 38, 2, 61, 39], [4, 40, 18, 2, 41, 19], [4, 40, 14, 2, 41, 15],
    [2, 146, 116], [3, 58, 36, 2, 59, 37], [4, 36, 16, 4, 37, 17], [4, 36, 12, 4, 37, 13],
    [2, 86, 68, 2, 87, 69], [4, 69, 43, 1, 70, 44], [6, 43, 19, 2, 44, 20], [6, 43, 15, 2, 44, 16],
    [4, 101, 81], [1, 80, 50, 4, 81, 51], [4, 50, 22, 4, 51, 23], [3, 36, 12, 8, 37, 13],
    [2, 116, 92, 2, 117, 93], [6, 58, 36, 2, 59, 37], [4, 46, 20, 6, 47, 21], [7, 42, 14, 4, 43, 15],
    [4, 133, 107], [8, 59, 37, 1, 60, 38], [8, 44, 20, 4, 45, 21], [12, 33, 11, 4, 34, 12],
    [3, 145, 115, 1, 146, 116], [4, 64, 40, 5, 65, 41], [11, 36, 16, 5, 37, 17], [11, 36, 12, 5, 37, 13],
];

const PATTERN_POSITION_TABLE: number[][] = [
    [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34],
    [6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50], [6, 30, 54],
    [6, 32, 58], [6, 34, 62], [6, 26, 46, 66],
];

const EXP_TABLE = new Array<number>(256);
const LOG_TABLE = new Array<number>(256);
for (let i = 0; i < 8; i++) EXP_TABLE[i] = 1 << i;
for (let i = 8; i < 256; i++) {
    EXP_TABLE[i] = EXP_TABLE[i - 4] ^ EXP_TABLE[i - 5] ^ EXP_TABLE[i - 6] ^ EXP_TABLE[i - 8];
}
for (let i = 0; i < 255; i++) LOG_TABLE[EXP_TABLE[i]] = i;

function glog(n: number): number {
    if (n < 1) throw new Error(`glog(${n})`);
    return LOG_TABLE[n];
}

function gexp(n: number): number {
    let val = n;
    while (val < 0) val += 255;
    while (val >= 255) val -= 255;
    return EXP_TABLE[val];
}

class QrPolynomial {
    num: number[];

    constructor(num: number[], shift: number) {
        let offset = 0;
        while (offset < num.length && num[offset] === 0) offset++;
        this.num = new Array<number>(num.length - offset + shift).fill(0);
        for (let i = 0; i < num.length - offset; i++) this.num[i] = num[i + offset];
    }

    get(index: number): number {
        return this.num[index];
    }

    getLength(): number {
        return this.num.length;
    }

    multiply(e: QrPolynomial): QrPolynomial {
        const num = new Array<number>(this.getLength() + e.getLength() - 1).fill(0);
        for (let i = 0; i < this.getLength(); i++) {
            for (let j = 0; j < e.getLength(); j++) {
                num[i + j] ^= gexp(glog(this.get(i)) + glog(e.get(j)));
            }
        }
        return new QrPolynomial(num, 0);
    }

    mod(e: QrPolynomial): QrPolynomial {
        if (this.getLength() - e.getLength() < 0) return this;
        const ratio = glog(this.get(0)) - glog(e.get(0));
        const num = this.num.slice();
        for (let i = 0; i < e.getLength(); i++) {
            num[i] ^= gexp(glog(e.get(i)) + ratio);
        }
        return new QrPolynomial(num, 0).mod(e);
    }
}

class QrBitBuffer {
    buffer: number[] = [];
    length = 0;

    put(num: number, len: number): void {
        for (let i = 0; i < len; i++) {
            this.putBit(((num >>> (len - i - 1)) & 1) === 1);
        }
    }

    putBit(bit: boolean): void {
        const bufIndex = Math.floor(this.length / 8);
        if (this.buffer.length <= bufIndex) this.buffer.push(0);
        if (bit) this.buffer[bufIndex] |= 0x80 >>> (this.length % 8);
        this.length++;
    }
}

function encodeUtf8Bytes(text: string): number[] {
    if (typeof TextEncoder !== 'undefined') {
        return Array.from(new TextEncoder().encode(text));
    }
    const bytes: number[] = [];
    for (let i = 0; i < text.length; i++) {
        bytes.push(text.charCodeAt(i) & 0xff);
    }
    return bytes;
}

function getRsBlocks(typeNumber: number, levelVal: number): Array<{ totalCount: number; dataCount: number }> {
    const tableIndex = (typeNumber - 1) * 4 + (levelVal === 1 ? 0 : levelVal === 0 ? 1 : levelVal === 3 ? 2 : 3);
    const row = RS_BLOCK_TABLE[tableIndex];
    if (!row) throw new Error(`Unsupported QR version ${typeNumber}`);
    const list: Array<{ totalCount: number; dataCount: number }> = [];
    for (let i = 0; i < row.length / 3; i++) {
        const count = row[i * 3];
        const totalCount = row[i * 3 + 1];
        const dataCount = row[i * 3 + 2];
        for (let j = 0; j < count; j++) list.push({ totalCount, dataCount });
    }
    return list;
}

const G15 = (1 << 10) | (1 << 8) | (1 << 5) | (1 << 4) | (1 << 2) | (1 << 1) | 1;
const G18 = (1 << 12) | (1 << 11) | (1 << 10) | (1 << 9) | (1 << 8) | (1 << 5) | (1 << 2) | 1;
const G15_MASK = (1 << 14) | (1 << 12) | (1 << 10) | (1 << 4) | (1 << 1);

function getBchDigit(data: number): number {
    let digit = 0;
    let d = data;
    while (d !== 0) {
        digit++;
        d >>>= 1;
    }
    return digit;
}

function getBchTypeInfo(data: number): number {
    let d = data << 10;
    while (getBchDigit(d) - getBchDigit(G15) >= 0) {
        d ^= G15 << (getBchDigit(d) - getBchDigit(G15));
    }
    return ((data << 10) | d) ^ G15_MASK;
}

function getBchTypeNumber(data: number): number {
    let d = data << 12;
    while (getBchDigit(d) - getBchDigit(G18) >= 0) {
        d ^= G18 << (getBchDigit(d) - getBchDigit(G18));
    }
    return (data << 12) | d;
}

function getMaskBit(pattern: number, i: number, j: number): boolean {
    switch (pattern) {
        case 0: return (i + j) % 2 === 0;
        case 1: return i % 2 === 0;
        case 2: return j % 3 === 0;
        case 3: return (i + j) % 3 === 0;
        case 4: return (Math.floor(i / 2) + Math.floor(j / 3)) % 2 === 0;
        case 5: return ((i * j) % 2) + ((i * j) % 3) === 0;
        case 6: return (((i * j) % 2) + ((i * j) % 3)) % 2 === 0;
        default: return (((i * j) % 3) + ((i + j) % 2)) % 2 === 0;
    }
}

export function generateQrMatrix(text: string, level: QrErrorLevel = 'M'): boolean[][] {
    const levelVal = ERROR_LEVELS[level] ?? ERROR_LEVELS.M;
    const bytes = encodeUtf8Bytes(text || ' ');

    let typeNumber = 1;
    for (; typeNumber <= 14; typeNumber++) {
        const blocks = getRsBlocks(typeNumber, levelVal);
        const totalBytes = blocks.reduce((acc, b) => acc + b.dataCount, 0);
        const bitBudget = 4 + (typeNumber < 10 ? 8 : 16) + bytes.length * 8;
        if (bitBudget <= totalBytes * 8) break;
    }
    if (typeNumber > 14) {
        throw new Error('QR payload exceeds supported Version 14 capacity.');
    }

    const rsBlocks = getRsBlocks(typeNumber, levelVal);
    const buffer = new QrBitBuffer();
    buffer.put(4, 4);
    buffer.put(bytes.length, typeNumber < 10 ? 8 : 16);
    bytes.forEach((b) => buffer.put(b, 8));

    const totalDataCount = rsBlocks.reduce((acc, b) => acc + b.dataCount, 0);
    if (buffer.length + 4 <= totalDataCount * 8) buffer.put(0, 4);
    while (buffer.length % 8 !== 0) buffer.putBit(false);
    while (buffer.length < totalDataCount * 8) {
        buffer.put(PAD0, 8);
        if (buffer.length >= totalDataCount * 8) break;
        buffer.put(PAD1, 8);
    }

    let offset = 0;
    let maxDc = 0;
    let maxEc = 0;
    const dcdata: number[][] = [];
    const ecdata: number[][] = [];

    for (let r = 0; r < rsBlocks.length; r++) {
        const dcCount = rsBlocks[r].dataCount;
        const ecCount = rsBlocks[r].totalCount - dcCount;
        maxDc = Math.max(maxDc, dcCount);
        maxEc = Math.max(maxEc, ecCount);
        const dc = new Array<number>(dcCount);
        for (let i = 0; i < dcCount; i++) dc[i] = 0xff & buffer.buffer[i + offset];
        offset += dcCount;
        dcdata.push(dc);

        let rsPoly = new QrPolynomial([1], 0);
        for (let i = 0; i < ecCount; i++) rsPoly = rsPoly.multiply(new QrPolynomial([1, gexp(i)], 0));
        const modPoly = new QrPolynomial(dc, rsPoly.getLength() - 1).mod(rsPoly);
        const ec = new Array<number>(rsPoly.getLength() - 1);
        for (let i = 0; i < ec.length; i++) {
            const modIdx = i + modPoly.getLength() - ec.length;
            ec[i] = modIdx >= 0 ? modPoly.get(modIdx) : 0;
        }
        ecdata.push(ec);
    }

    const codewords: number[] = [];
    for (let i = 0; i < maxDc; i++) {
        for (let r = 0; r < rsBlocks.length; r++) {
            if (i < dcdata[r].length) codewords.push(dcdata[r][i]);
        }
    }
    for (let i = 0; i < maxEc; i++) {
        for (let r = 0; r < rsBlocks.length; r++) {
            if (i < ecdata[r].length) codewords.push(ecdata[r][i]);
        }
    }

    const moduleCount = typeNumber * 4 + 17;
    const buildGrid = (pattern: number): boolean[][] => {
        const grid: Array<Array<boolean | null>> = Array.from({ length: moduleCount }, () =>
            new Array<boolean | null>(moduleCount).fill(null),
        );

        const placeFinder = (row: number, col: number) => {
            for (let r = -1; r <= 7; r++) {
                if (row + r < 0 || row + r >= moduleCount) continue;
                for (let c = -1; c <= 7; c++) {
                    if (col + c < 0 || col + c >= moduleCount) continue;
                    grid[row + r][col + c] =
                        (0 <= r && r <= 6 && (c === 0 || c === 6)) ||
                        (0 <= c && c <= 6 && (r === 0 || r === 6)) ||
                        (2 <= r && r <= 4 && 2 <= c && c <= 4);
                }
            }
        };

        placeFinder(0, 0);
        placeFinder(moduleCount - 7, 0);
        placeFinder(0, moduleCount - 7);

        const pos = PATTERN_POSITION_TABLE[typeNumber - 1] ?? [];
        for (const rCenter of pos) {
            for (const cCenter of pos) {
                if (grid[rCenter][cCenter] !== null) continue;
                for (let r = -2; r <= 2; r++) {
                    for (let c = -2; c <= 2; c++) {
                        grid[rCenter + r][cCenter + c] =
                            Math.abs(r) === 2 || Math.abs(c) === 2 || (r === 0 && c === 0);
                    }
                }
            }
        }

        for (let r = 8; r < moduleCount - 8; r++) {
            if (grid[r][6] === null) grid[r][6] = r % 2 === 0;
        }
        for (let c = 8; c < moduleCount - 8; c++) {
            if (grid[6][c] === null) grid[6][c] = c % 2 === 0;
        }

        const bits = getBchTypeInfo((levelVal << 3) | pattern);
        for (let i = 0; i < 15; i++) {
            const mod = ((bits >> i) & 1) === 1;
            if (i < 6) grid[i][8] = mod;
            else if (i < 8) grid[i + 1][8] = mod;
            else grid[moduleCount - 15 + i][8] = mod;

            if (i < 8) grid[8][moduleCount - i - 1] = mod;
            else if (i < 9) grid[8][15 - i] = mod;
            else grid[8][15 - i - 1] = mod;
        }
        grid[moduleCount - 8][8] = true;

        if (typeNumber >= 7) {
            const versionBits = getBchTypeNumber(typeNumber);
            for (let i = 0; i < 18; i++) {
                const mod = ((versionBits >> i) & 1) === 1;
                grid[Math.floor(i / 3)][(i % 3) + moduleCount - 8 - 3] = mod;
                grid[(i % 3) + moduleCount - 8 - 3][Math.floor(i / 3)] = mod;
            }
        }

        let inc = -1;
        let row = moduleCount - 1;
        let bitIdx = 7;
        let byteIdx = 0;
        for (let col = moduleCount - 1; col > 0; col -= 2) {
            if (col === 6) col--;
            while (true) {
                for (let c = 0; c < 2; c++) {
                    if (grid[row][col - c] === null) {
                        let dark = byteIdx < codewords.length && ((codewords[byteIdx] >>> bitIdx) & 1) === 1;
                        if (getMaskBit(pattern, row, col - c)) dark = !dark;
                        grid[row][col - c] = dark;
                        bitIdx--;
                        if (bitIdx === -1) {
                            byteIdx++;
                            bitIdx = 7;
                        }
                    }
                }
                row += inc;
                if (row < 0 || row >= moduleCount) {
                    row -= inc;
                    inc = -inc;
                    break;
                }
            }
        }

        return grid.map((r) => r.map(Boolean));
    };

    let bestGrid = buildGrid(0);
    let bestScore = Number.POSITIVE_INFINITY;
    for (let mask = 0; mask < 8; mask++) {
        const candidate = buildGrid(mask);
        let penalty = 0;
        for (let r = 0; r < moduleCount - 1; r++) {
            for (let c = 0; c < moduleCount - 1; c++) {
                const v = candidate[r][c];
                if (v === candidate[r + 1][c] && v === candidate[r][c + 1] && v === candidate[r + 1][c + 1]) {
                    penalty += 3;
                }
            }
        }
        if (penalty < bestScore) {
            bestScore = penalty;
            bestGrid = candidate;
        }
    }

    return bestGrid;
}
