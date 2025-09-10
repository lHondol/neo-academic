import { PropsWithChildren } from 'react';
import {Header} from "@/components/ui/header";

function PageLayout({ children }: PropsWithChildren) {
    return (
        <div className="flex flex-col">
            <Header/>
            <main className="flex-1 p-4">{children}</main>
        </div>
    );
}

export { PageLayout };
