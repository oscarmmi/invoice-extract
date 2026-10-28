<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';

interface InvoiceSample {
    id: number;
    title: string;
    raw_text: string;
}

interface LineItem {
    description: string | null;
    quantity: number | null;
    unit_price: number | null;
    amount: number | null;
}

interface InvoicePayload {
    vendor: string | null;
    invoice_number: string | null;
    issue_date: string | null;
    currency: string | null;
    total: string | number | null;
    line_items: LineItem[];
    valid: boolean;
    errors: string[];
}

interface ExtractionResult {
    run: { id: number; status: string };
    payload: InvoicePayload;
}

const props = defineProps<{ samples: InvoiceSample[] }>();
const rawText = ref('');
const selectedSampleId = ref<number | null>(null);
const result = ref<ExtractionResult | null>(null);
const isLoading = ref(false);
const requestError = ref('');
const copied = ref(false);

const jsonPreview = computed(() =>
    result.value ? JSON.stringify(result.value.payload, null, 2) : '',
);

const fields = computed(() => {
    if (!result.value) return [];

    const payload = result.value.payload;
    return [
        { label: 'Vendor', value: payload.vendor },
        { label: 'Invoice number', value: payload.invoice_number },
        { label: 'Issue date', value: payload.issue_date },
        { label: 'Currency', value: payload.currency },
        {
            label: 'Total',
            value:
                payload.total === null
                    ? null
                    : `${payload.currency ?? ''} ${Number(payload.total).toFixed(2)}`.trim(),
        },
    ];
});

function loadSample(sample: InvoiceSample) {
    rawText.value = sample.raw_text;
    selectedSampleId.value = sample.id;
    result.value = null;
    requestError.value = '';
}

function clearWorkspace() {
    rawText.value = '';
    selectedSampleId.value = null;
    result.value = null;
    requestError.value = '';
}

async function extractInvoice() {
    if (isLoading.value || rawText.value.trim().length < 10) return;

    isLoading.value = true;
    requestError.value = '';
    result.value = null;

    try {
        const csrfToken = document.querySelector<HTMLMetaElement>(
            'meta[name="csrf-token"]',
        )?.content;
        const response = await fetch('/extract', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: JSON.stringify({ raw_text: rawText.value }),
        });
        const body = await response.json();

        if (!response.ok) {
            requestError.value =
                body.message ?? 'Extraction request could not be completed.';
            return;
        }

        result.value = body as ExtractionResult;
    } catch {
        requestError.value =
            'Could not reach the extraction service. Please try again.';
    } finally {
        isLoading.value = false;
    }
}

async function copyJson() {
    if (!jsonPreview.value) return;
    await navigator.clipboard.writeText(jsonPreview.value);
    copied.value = true;
    window.setTimeout(() => (copied.value = false), 1600);
}
</script>

<template>
    <Head title="Invoice Extract Desk">
        <meta
            name="description"
            content="Turn invoice text into structured, validated data."
        />
    </Head>

    <div class="min-h-screen bg-[#f5f6f4] text-[#1d2924]">
        <header class="border-b border-[#e6e9e5] bg-white">
            <div
                class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-5 sm:px-8"
            >
                <a
                    href="/"
                    class="flex items-center gap-3"
                    aria-label="Invoice Extract Desk home"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#163d31] text-white shadow-sm"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            class="h-5 w-5"
                            aria-hidden="true"
                        >
                            <path
                                d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M14 4v4h4M8.5 12h7M8.5 15.5h5"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>
                    <span>
                        <span
                            class="block text-[15px] font-semibold tracking-[-0.02em]"
                            >Invoice Extract Desk</span
                        >
                        <span
                            class="block text-[11px] font-medium tracking-[0.08em] text-[#76817b] uppercase"
                            >Harbor Desk · Sandbox</span
                        >
                    </span>
                </a>
                <div class="flex items-center gap-3">
                    <span
                        class="hidden items-center gap-2 rounded-full border border-[#dfe8e2] bg-[#f6faf7] px-3 py-1.5 text-xs font-medium text-[#355a48] sm:inline-flex"
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full bg-[#40a371]"
                        ></span>
                        Extraction ready
                    </span>
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e8eee9] text-xs font-semibold text-[#315442]"
                    >
                        HD
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1440px] px-5 py-8 sm:px-8 lg:py-10">
            <div
                class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-end"
            >
                <div>
                    <div
                        class="mb-3 flex items-center gap-2 text-xs font-semibold tracking-[0.1em] text-[#668174] uppercase"
                    >
                        <span>Operations</span
                        ><span class="text-[#b3bdb7]">/</span
                        ><span class="text-[#335b49]">Invoice desk</span>
                    </div>
                    <h1
                        class="text-[30px] leading-tight font-semibold tracking-[-0.04em] sm:text-[36px]"
                    >
                        Invoice extraction
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-[#6d7973]">
                        Turn unstructured invoice text into clean, reviewable
                        data in seconds.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs text-[#718078]">
                    <span
                        class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#416b55] shadow-[0_1px_2px_rgba(28,52,39,.08)]"
                        >01</span
                    >
                    <span>Paste text</span
                    ><span class="mx-1 text-[#b7c0ba]">→</span>
                    <span
                        class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#416b55] shadow-[0_1px_2px_rgba(28,52,39,.08)]"
                        >02</span
                    >
                    <span>Review fields</span>
                </div>
            </div>

            <div
                class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.05fr)_minmax(450px,.95fr)]"
            >
                <section
                    class="overflow-hidden rounded-2xl border border-[#e3e8e3] bg-white shadow-[0_3px_16px_rgba(33,53,42,.035)]"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#edf0ed] px-5 py-4 sm:px-6"
                    >
                        <div>
                            <h2 class="text-sm font-semibold">
                                Source document
                            </h2>
                            <p class="mt-1 text-xs text-[#89938d]">
                                Paste invoice text or start with a sample
                            </p>
                        </div>
                        <button
                            type="button"
                            class="rounded-lg px-3 py-2 text-xs font-medium text-[#738078] transition hover:bg-[#f5f7f5] hover:text-[#31493a]"
                            @click="clearWorkspace"
                        >
                            Clear
                        </button>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="mb-4 flex items-center justify-between">
                            <label
                                for="invoice-text"
                                class="text-xs font-semibold text-[#47574e]"
                                >Invoice text</label
                            >
                            <span class="text-[11px] text-[#9aa39e]"
                                >{{ rawText.length.toLocaleString() }} /
                                20,000</span
                            >
                        </div>
                        <textarea
                            id="invoice-text"
                            v-model="rawText"
                            maxlength="20000"
                            rows="15"
                            placeholder="Paste invoice text here…"
                            class="w-full resize-y rounded-xl border border-[#e2e7e2] bg-[#fbfcfb] px-4 py-4 font-mono text-[12px] leading-[1.8] text-[#405148] transition outline-none placeholder:text-[#a8b0ab] focus:border-[#7ca18d] focus:bg-white focus:ring-4 focus:ring-[#467354]/[0.07]"
                            @input="selectedSampleId = null"
                        ></textarea>

                        <div class="mt-5">
                            <div class="mb-3 flex items-center justify-between">
                                <h3
                                    class="text-xs font-semibold text-[#47574e]"
                                >
                                    Try a sample invoice
                                </h3>
                                <span class="text-[11px] text-[#9aa39e]"
                                    >Fictional data</span
                                >
                            </div>
                            <div class="grid gap-2 sm:grid-cols-2">
                                <button
                                    v-for="sample in props.samples"
                                    :key="sample.id"
                                    type="button"
                                    class="group flex min-h-[58px] items-center justify-between rounded-xl border px-3.5 py-3 text-left transition"
                                    :class="
                                        selectedSampleId === sample.id
                                            ? 'border-[#789b84] bg-[#f4f8f4]'
                                            : 'border-[#e9ede9] bg-white hover:border-[#c7d4ca] hover:bg-[#fafcfb]'
                                    "
                                    @click="loadSample(sample)"
                                >
                                    <span
                                        class="pr-2 text-xs leading-5 font-medium text-[#4a5b51]"
                                        >{{ sample.title }}</span
                                    >
                                    <svg
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        class="h-4 w-4 shrink-0 text-[#90a096] transition group-hover:translate-x-0.5 group-hover:text-[#42684f]"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M4 10h12m-5-5 5 5-5 5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div
                            v-if="requestError"
                            role="alert"
                            class="mt-4 rounded-xl border border-[#f0d4ce] bg-[#fff8f6] px-4 py-3 text-xs leading-5 text-[#9a4638]"
                        >
                            {{ requestError }}
                        </div>

                        <div
                            class="mt-6 flex flex-col-reverse items-stretch justify-between gap-3 border-t border-[#edf0ed] pt-5 sm:flex-row sm:items-center"
                        >
                            <p class="text-[11px] text-[#929c96]">
                                No emails sent · No payments processed
                            </p>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#1e4b39] px-5 text-sm font-semibold text-white shadow-[0_2px_4px_rgba(25,65,45,.15)] transition hover:bg-[#173d2e] disabled:cursor-not-allowed disabled:opacity-45"
                                :disabled="
                                    rawText.trim().length < 10 || isLoading
                                "
                                @click="extractInvoice"
                            >
                                <svg
                                    v-if="isLoading"
                                    class="h-4 w-4 animate-spin"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                        stroke="currentColor"
                                        stroke-opacity=".3"
                                        stroke-width="3"
                                    />
                                    <path
                                        d="M21 12a9 9 0 0 0-9-9"
                                        stroke="currentColor"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    class="h-4 w-4"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M10 2.5v3m0 9v3m7.5-7.5h-3m-9 0h-3m13.303-5.303-2.121 2.121m-6.364 6.364-2.121 2.121m10.606 0-2.121-2.121m-6.364-6.364L4.192 4.192"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                {{
                                    isLoading
                                        ? 'Extracting…'
                                        : 'Extract invoice'
                                }}
                            </button>
                        </div>
                    </div>
                </section>

                <div class="space-y-5">
                    <section
                        class="overflow-hidden rounded-2xl border border-[#e3e8e3] bg-white shadow-[0_3px_16px_rgba(33,53,42,.035)]"
                    >
                        <div
                            class="flex items-center justify-between border-b border-[#edf0ed] px-5 py-4 sm:px-6"
                        >
                            <div>
                                <h2 class="text-sm font-semibold">
                                    Extracted fields
                                </h2>
                                <p class="mt-1 text-xs text-[#89938d]">
                                    Structured preview with schema validation
                                </p>
                            </div>
                            <span
                                v-if="result"
                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold tracking-wide uppercase"
                                :class="
                                    result.payload.valid
                                        ? 'bg-[#edf7ef] text-[#3d7950]'
                                        : 'bg-[#fff3e3] text-[#9b6925]'
                                "
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="
                                        result.payload.valid
                                            ? 'bg-[#58a66b]'
                                            : 'bg-[#d29a45]'
                                    "
                                ></span>
                                {{
                                    result.payload.valid
                                        ? 'Validated'
                                        : 'Needs review'
                                }}
                            </span>
                            <span
                                v-else
                                class="rounded-full bg-[#f3f5f3] px-2.5 py-1 text-[10px] font-semibold tracking-wide text-[#89938d] uppercase"
                                >Awaiting input</span
                            >
                        </div>

                        <div v-if="result" class="p-5 sm:p-6">
                            <div class="grid gap-x-6 sm:grid-cols-2">
                                <div
                                    v-for="field in fields"
                                    :key="field.label"
                                    class="border-b border-[#edf0ed] py-3.5 first:pt-1 sm:first:pt-1"
                                >
                                    <p
                                        class="text-[10px] font-semibold tracking-[0.09em] text-[#929c96] uppercase"
                                    >
                                        {{ field.label }}
                                    </p>
                                    <p
                                        class="mt-1.5 min-h-5 text-sm font-medium"
                                        :class="
                                            field.value
                                                ? 'text-[#2b3b32]'
                                                : 'text-[#b66b53]'
                                        "
                                    >
                                        {{ field.value ?? 'Not found' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div
                                    class="mb-2.5 flex items-center justify-between"
                                >
                                    <h3
                                        class="text-[11px] font-semibold tracking-[0.07em] text-[#6b7b71] uppercase"
                                    >
                                        Line items
                                    </h3>
                                    <span class="text-[11px] text-[#9aa39e]"
                                        >{{
                                            result.payload.line_items.length
                                        }}
                                        rows</span
                                    >
                                </div>
                                <div
                                    v-if="result.payload.line_items.length"
                                    class="overflow-x-auto rounded-xl border border-[#e9ede9]"
                                >
                                    <table
                                        class="w-full min-w-[420px] text-left text-xs"
                                    >
                                        <thead
                                            class="bg-[#f8faf8] text-[10px] tracking-wide text-[#87928b] uppercase"
                                        >
                                            <tr>
                                                <th
                                                    class="px-3 py-2.5 font-semibold"
                                                >
                                                    Description
                                                </th>
                                                <th
                                                    class="px-3 py-2.5 text-right font-semibold"
                                                >
                                                    Qty
                                                </th>
                                                <th
                                                    class="px-3 py-2.5 text-right font-semibold"
                                                >
                                                    Unit
                                                </th>
                                                <th
                                                    class="px-3 py-2.5 text-right font-semibold"
                                                >
                                                    Amount
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody
                                            class="divide-y divide-[#edf0ed]"
                                        >
                                            <tr
                                                v-for="(item, index) in result
                                                    .payload.line_items"
                                                :key="index"
                                                class="text-[#4d5b52]"
                                            >
                                                <td
                                                    class="max-w-[180px] truncate px-3 py-3 font-medium"
                                                >
                                                    {{
                                                        item.description ?? '—'
                                                    }}
                                                </td>
                                                <td
                                                    class="px-3 py-3 text-right tabular-nums"
                                                >
                                                    {{ item.quantity ?? '—' }}
                                                </td>
                                                <td
                                                    class="px-3 py-3 text-right tabular-nums"
                                                >
                                                    {{
                                                        item.unit_price?.toFixed(
                                                            2,
                                                        ) ?? '—'
                                                    }}
                                                </td>
                                                <td
                                                    class="px-3 py-3 text-right font-medium tabular-nums"
                                                >
                                                    {{
                                                        item.amount?.toFixed(
                                                            2,
                                                        ) ?? '—'
                                                    }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div
                                    v-else
                                    class="rounded-xl border border-dashed border-[#e1e7e2] px-4 py-5 text-center text-xs text-[#9aa39e]"
                                >
                                    No line items were detected.
                                </div>
                            </div>

                            <div
                                v-if="result.payload.errors.length"
                                class="mt-5 rounded-xl border border-[#f0dfc3] bg-[#fffaf1] px-4 py-3.5"
                            >
                                <h3
                                    class="mb-2 text-xs font-semibold text-[#8b6229]"
                                >
                                    Review required
                                </h3>
                                <ul
                                    class="space-y-1.5 text-xs leading-5 text-[#846c4d]"
                                >
                                    <li
                                        v-for="error in result.payload.errors"
                                        :key="error"
                                        class="flex gap-2"
                                    >
                                        <span class="mt-0.5 text-[#c39248]"
                                            >•</span
                                        ><span>{{ error }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div
                            v-else
                            class="flex min-h-[290px] flex-col items-center justify-center px-6 py-12 text-center"
                        >
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f1f5f1] text-[#6f927b]"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    class="h-7 w-7"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M14 4v4h4M8.5 12h7M8.5 15.5h5"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </div>
                            <h3
                                class="mt-4 text-sm font-semibold text-[#47574e]"
                            >
                                Your preview will appear here
                            </h3>
                            <p
                                class="mt-1.5 max-w-xs text-xs leading-5 text-[#929c96]"
                            >
                                Add invoice text on the left and run extraction
                                to review the fields and any validation notes.
                            </p>
                        </div>
                    </section>

                    <section
                        class="overflow-hidden rounded-2xl border border-[#e3e8e3] bg-[#17241e] shadow-[0_3px_16px_rgba(33,53,42,.06)]"
                    >
                        <div
                            class="flex items-center justify-between border-b border-white/[0.08] px-5 py-4 sm:px-6"
                        >
                            <div>
                                <h2 class="text-sm font-semibold text-white">
                                    JSON payload
                                </h2>
                                <p class="mt-1 text-xs text-[#9ba9a0]">
                                    Machine-readable output
                                </p>
                            </div>
                            <button
                                type="button"
                                class="rounded-lg border border-white/[0.12] px-3 py-1.5 text-[11px] font-medium text-[#d1dbd4] transition hover:bg-white/[0.08] disabled:cursor-not-allowed disabled:opacity-40"
                                :disabled="!result"
                                @click="copyJson"
                            >
                                {{ copied ? 'Copied' : 'Copy JSON' }}
                            </button>
                        </div>
                        <pre
                            v-if="result"
                            class="max-h-[360px] overflow-auto px-5 py-5 font-mono text-[11px] leading-[1.75] text-[#bdd7c5] sm:px-6"
                        ><code>{{ jsonPreview }}</code></pre>
                        <div
                            v-else
                            class="flex min-h-[150px] items-center justify-center px-5 py-8 font-mono text-xs text-[#78887e]"
                        >
                            <span
                                >{ }
                                <span
                                    class="ml-2 font-sans text-[11px] text-[#8e9e93]"
                                    >Waiting for extraction</span
                                ></span
                            >
                        </div>
                    </section>

                    <div
                        class="flex items-start gap-3 rounded-xl border border-[#e4e9e4] bg-[#f9faf8] px-4 py-3.5"
                    >
                        <span class="mt-0.5 text-[#77907e]">
                            <svg
                                viewBox="0 0 20 20"
                                fill="none"
                                class="h-4 w-4"
                                aria-hidden="true"
                            >
                                <path
                                    d="M10 2.5 3.5 5v4.25c0 4.1 2.77 6.75 6.5 8.25 3.73-1.5 6.5-4.15 6.5-8.25V5L10 2.5Z"
                                    stroke="currentColor"
                                    stroke-width="1.4"
                                    stroke-linejoin="round"
                                />
                                <path
                                    d="m7.25 10 1.8 1.8 3.7-3.8"
                                    stroke="currentColor"
                                    stroke-width="1.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <p class="text-[11px] leading-5 text-[#79867d]">
                            Review extracted values before using them in another
                            system. Sample invoices contain fictional data only.
                        </p>
                    </div>
                </div>
            </div>

            <footer
                class="mt-10 flex flex-col justify-between gap-2 border-t border-[#e2e7e2] pt-5 text-[10px] tracking-[0.06em] text-[#9aa39e] uppercase sm:flex-row"
            >
                <span>Harbor Desk · Invoice extraction sandbox</span>
                <span>Structured output · Human review · No side effects</span>
            </footer>
        </main>
    </div>
</template>
