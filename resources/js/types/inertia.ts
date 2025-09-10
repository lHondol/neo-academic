import { PageProps as BasePageProps } from '@inertiajs/core';

export interface AuthUser {
    id: string;
    name: string;
    username: string;
    roles: string[];
    permissions: string[];
}

export interface PageProps extends BasePageProps {
    name: string;
    auth: {
        user: AuthUser | null;
    };
    success: string;
}
