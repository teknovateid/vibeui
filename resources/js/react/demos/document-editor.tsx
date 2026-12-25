import * as React from 'react';
import { DocumentEditor, type DocumentEditorHandle } from '../components/DocumentEditor';

const NDA_HTML = `
<h1>NON-DISCLOSURE AGREEMENT</h1>
<p>This Non-Disclosure Agreement (<strong>"Agreement"</strong>) is entered into by and between <strong>[Disclosing Party]</strong> and <strong>[Receiving Party]</strong>.</p>
<h2>1. Confidential Information</h2>
<p>All technical, financial, and business information disclosed under this Agreement shall remain strictly confidential.</p>
<ul>
  <li>Product roadmaps and source code</li>
  <li>Financial forecasts and pricing models</li>
</ul>
`;

export function DocumentEditorOverviewDemo() {
    const [html, setHtml] = React.useState(NDA_HTML);
    return (
        <div className="w-full">
            <DocumentEditor
                name="document_html"
                filename="non-disclosure-agreement"
                value={html}
                onChange={setHtml}
                pageFormat="A4"
                height={520}
                headerLeft="CONFIDENTIAL"
                headerRight="Ref: NDA-2026-01"
                footerLeft="Vibe UI Legal"
                footerCenter="Non-Disclosure Agreement"
                footerRight="Page 1"
                uploadUrl="/docs/blade/document-editor/upload"
            />
        </div>
    );
}

export function DocumentEditorPageSetupDemo() {
    const ref = React.useRef<DocumentEditorHandle>(null);
    return (
        <div className="w-full">
            <DocumentEditor
                ref={ref}
                filename="quarterly-report"
                pageFormat="Letter"
                orientation="landscape"
                margins={{ top: 1.5, right: 1.8, bottom: 1.5, left: 1.8 }}
                height={460}
                headerLeft="Quarterly Report"
                headerRight="Q4 2026"
                footerLeft="Internal Use"
                footerCenter="Acme Corp"
                footerRight="Draft"
                defaultValue="<h2>Quarterly Report — Q4 2026</h2><p>Configured with <strong>Letter</strong> paper, <strong>landscape</strong> orientation, and custom centimeter margins.</p>"
            />
        </div>
    );
}

export function DocumentEditorImageUploadDemo() {
    return (
        <div className="w-full">
            <DocumentEditor
                filename="image-demo"
                height={420}
                uploadUrl="/docs/blade/document-editor/upload"
                imageMode="both"
                maxImageSize={5}
                uploadField="image"
                defaultValue="<h2>Image Upload Demo</h2><p>Click the image icon in the toolbar to insert an external URL or upload a local image file.</p>"
            />
        </div>
    );
}

export function DocumentEditorReadonlyDemo() {
    return (
        <div className="w-full">
            <DocumentEditor
                filename="approved-contract"
                height={360}
                readonly
                headerLeft="APPROVED"
                headerRight="v2.1"
                defaultValue="<h2>Approved Contract</h2><p>This document is locked in read-only mode. Toolbar actions and editing are disabled.</p>"
            />
        </div>
    );
}
