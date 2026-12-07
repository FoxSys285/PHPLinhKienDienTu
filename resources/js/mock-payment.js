const qrSize = 29;
const qrDataCodewords = 55;
const qrErrorCorrectionCodewords = 15;

function appendBits(bits, value, length) {
    for (let index = length - 1; index >= 0; index -= 1) {
        bits.push((value >>> index) & 1);
    }
}

function multiplyInGaloisField(left, right) {
    let result = 0;

    for (let bit = 7; bit >= 0; bit -= 1) {
        result = (result << 1) ^ ((result >>> 7) * 0x11d);

        if (((right >>> bit) & 1) !== 0) {
            result ^= left;
        }
    }

    return result;
}

function createErrorCorrectionCodewords(dataCodewords) {
    let generator = [1];
    let root = 1;

    for (let index = 0; index < qrErrorCorrectionCodewords; index += 1) {
        const nextGenerator = new Array(generator.length + 1).fill(0);

        generator.forEach((coefficient, coefficientIndex) => {
            nextGenerator[coefficientIndex] ^= coefficient;
            nextGenerator[coefficientIndex + 1] ^= multiplyInGaloisField(coefficient, root);
        });

        generator = nextGenerator;
        root = multiplyInGaloisField(root, 2);
    }

    const remainder = [...dataCodewords, ...new Array(qrErrorCorrectionCodewords).fill(0)];

    for (let index = 0; index < dataCodewords.length; index += 1) {
        const factor = remainder[index];

        for (let coefficientIndex = 0; coefficientIndex < generator.length; coefficientIndex += 1) {
            remainder[index + coefficientIndex] ^= multiplyInGaloisField(generator[coefficientIndex], factor);
        }
    }

    return remainder.slice(dataCodewords.length);
}

function encodeQrData(value) {
    const bytes = [...new TextEncoder().encode(value)];

    if (bytes.length > 53) {
        throw new Error('Demo payment QR payload exceeds version 3 capacity.');
    }

    const bits = [];
    const capacity = qrDataCodewords * 8;
    appendBits(bits, 0b0100, 4);
    appendBits(bits, bytes.length, 8);
    bytes.forEach((byte) => appendBits(bits, byte, 8));

    for (let index = 0; index < Math.min(4, capacity - bits.length); index += 1) {
        bits.push(0);
    }

    while (bits.length % 8 !== 0) {
        bits.push(0);
    }

    const codewords = [];

    for (let index = 0; index < bits.length; index += 8) {
        codewords.push(bits.slice(index, index + 8).reduce((byte, bit) => (byte << 1) | bit, 0));
    }

    for (let pad = 0xec; codewords.length < qrDataCodewords; pad ^= 0xec ^ 0x11) {
        codewords.push(pad);
    }

    return [...codewords, ...createErrorCorrectionCodewords(codewords)];
}

function createQrMatrix(value) {
    const matrix = Array.from({ length: qrSize }, () => new Array(qrSize).fill(false));
    const reserved = Array.from({ length: qrSize }, () => new Array(qrSize).fill(false));

    const setModule = (x, y, isDark) => {
        matrix[y][x] = isDark;
        reserved[y][x] = true;
    };

    const drawFinder = (left, top) => {
        for (let y = -1; y <= 7; y += 1) {
            for (let x = -1; x <= 7; x += 1) {
                const matrixX = left + x;
                const matrixY = top + y;

                if (matrixX < 0 || matrixX >= qrSize || matrixY < 0 || matrixY >= qrSize) {
                    continue;
                }

                const insideFinder = x >= 0 && x <= 6 && y >= 0 && y <= 6;
                const isBorder = x === 0 || x === 6 || y === 0 || y === 6;
                const isCenter = x >= 2 && x <= 4 && y >= 2 && y <= 4;
                setModule(matrixX, matrixY, insideFinder && (isBorder || isCenter));
            }
        }
    };

    drawFinder(0, 0);
    drawFinder(qrSize - 7, 0);
    drawFinder(0, qrSize - 7);

    for (let index = 8; index < qrSize - 8; index += 1) {
        setModule(index, 6, index % 2 === 0);
        setModule(6, index, index % 2 === 0);
    }

    for (let y = -2; y <= 2; y += 1) {
        for (let x = -2; x <= 2; x += 1) {
            const distance = Math.max(Math.abs(x), Math.abs(y));
            setModule(22 + x, 22 + y, distance === 2 || distance === 0);
        }
    }

    const formatData = 0b01000;
    let formatRemainder = formatData;

    for (let index = 0; index < 10; index += 1) {
        formatRemainder = (formatRemainder << 1) ^ ((formatRemainder >>> 9) * 0x537);
    }

    const formatBits = ((formatData << 10) | formatRemainder) ^ 0x5412;
    const formatBit = (index) => ((formatBits >>> index) & 1) !== 0;

    for (let index = 0; index <= 5; index += 1) {
        setModule(8, index, formatBit(index));
    }

    setModule(8, 7, formatBit(6));
    setModule(8, 8, formatBit(7));
    setModule(7, 8, formatBit(8));

    for (let index = 9; index < 15; index += 1) {
        setModule(14 - index, 8, formatBit(index));
    }

    for (let index = 0; index < 8; index += 1) {
        setModule(qrSize - 1 - index, 8, formatBit(index));
    }

    for (let index = 8; index < 15; index += 1) {
        setModule(8, qrSize - 15 + index, formatBit(index));
    }

    setModule(8, qrSize - 8, true);

    const dataBits = encodeQrData(value).flatMap((codeword) => {
        const codewordBits = [];
        appendBits(codewordBits, codeword, 8);

        return codewordBits;
    });
    let dataBitIndex = 0;

    for (let right = qrSize - 1; right >= 1;) {
        if (right === 6) {
            right = 5;
        }

        for (let verticalIndex = 0; verticalIndex < qrSize; verticalIndex += 1) {
            const y = ((right + 1) & 2) === 0 ? qrSize - 1 - verticalIndex : verticalIndex;

            for (let offset = 0; offset < 2; offset += 1) {
                const x = right - offset;

                if (reserved[y][x]) {
                    continue;
                }

                const dataBit = dataBits[dataBitIndex] ?? 0;
                matrix[y][x] = (dataBit ^ Number((x + y) % 2 === 0)) === 1;
                dataBitIndex += 1;
            }
        }

        right -= 2;
    }

    return matrix;
}

function renderQr(container, value) {
    const namespace = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(namespace, 'svg');
    const path = document.createElementNS(namespace, 'path');
    const quietZone = 4;
    let pathData = '';

    createQrMatrix(value).forEach((row, y) => {
        row.forEach((isDark, x) => {
            if (isDark) {
                pathData += `M${x + quietZone} ${y + quietZone}h1v1h-1z`;
            }
        });
    });

    svg.setAttribute('viewBox', `0 0 ${qrSize + quietZone * 2} ${qrSize + quietZone * 2}`);
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', 'Mã QR giao dịch demo');
    svg.setAttribute('class', 'size-full');
    svg.setAttribute('shape-rendering', 'crispEdges');

    const background = document.createElementNS(namespace, 'rect');
    background.setAttribute('width', '100%');
    background.setAttribute('height', '100%');
    background.setAttribute('fill', '#ffffff');
    path.setAttribute('d', pathData);
    path.setAttribute('fill', '#10213d');
    svg.append(background, path);
    container.replaceChildren(svg);
}

export function initializeMockPayment() {
    const qrContainer = document.querySelector('[data-demo-payment-qr]');
    const countdown = document.querySelector('[data-payment-countdown]');

    if (qrContainer) {
        try {
            renderQr(qrContainer, qrContainer.dataset.qrValue ?? 'DEMO');
        } catch {
            qrContainer.textContent = 'Không thể tạo mã QR demo cho giao dịch này.';
        }
    }

    if (!countdown) {
        return;
    }

    const expirationTime = Number(countdown.dataset.expiresAt);
    const paymentForm = document.querySelector('[data-mock-payment-form]');
    const expiredMessage = document.querySelector('[data-payment-expired]');
    let isRefreshingExpiredPage = false;

    const updateCountdown = () => {
        const secondsRemaining = Math.max(0, Math.ceil((expirationTime - Date.now()) / 1000));
        const minutes = Math.floor(secondsRemaining / 60).toString().padStart(2, '0');
        const seconds = (secondsRemaining % 60).toString().padStart(2, '0');
        countdown.textContent = `${minutes}:${seconds}`;

        if (secondsRemaining === 0) {
            paymentForm?.querySelectorAll('button').forEach((button) => {
                button.disabled = true;
            });

            if (expiredMessage) {
                expiredMessage.hidden = false;
            }

            if (!isRefreshingExpiredPage) {
                isRefreshingExpiredPage = true;
                window.setTimeout(() => window.location.reload(), 1200);
            }

            return;
        }

        window.setTimeout(updateCountdown, 1000);
    };

    updateCountdown();
}
