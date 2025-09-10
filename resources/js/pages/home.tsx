import { PageProps } from '@/types/inertia';
import { usePage } from '@inertiajs/react';

export default function Home() {
    const { props } = usePage<PageProps>();
    return <div>{props.name}</div>;
}
