import { Logo } from '@/components/logo';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle} from '@/components/ui/card';
import { FloatingLabel } from '@/components/ui/floating-label';
import { Input } from '@/components/ui/input';
import { cn } from '@/lib/utils';
import { Form, usePage } from '@inertiajs/react';
import { AlertCircleIcon } from 'lucide-react';
import AuthController from "@/actions/App/Http/Controllers/Auth/AuthController";

export default function SignIn() {
    const { props } = usePage();
    const errors = props.errors || {};

    return (
        <div className={cn('min-h-screen bg-gray-50')}>
            {Object.keys(errors).length > 0 && (
                <Alert variant="destructive" key={Date.now()}>
                    <AlertCircleIcon className="h-5 w-5" />
                    <AlertTitle>Sign in failed</AlertTitle>
                    <AlertDescription>
                        {Object.values(errors).map((err, i) => (
                            <p key={i}>{err as string}</p>
                        ))}
                    </AlertDescription>
                </Alert>
            )}

            <div className={cn('flex h-screen w-full flex-col items-center justify-around p-20')}>
                <Logo size="lg" />
                <Card className={cn('w-[300px] shadow-2xl border-0 bg-card/95 backdrop-blur-sm')}>
                    <CardHeader className={cn('space-y-1 py-8 text-center border-none')}>
                        <CardTitle className={'w-full text-lg'}>Welcome to {import.meta.env.VITE_APP_NAME}</CardTitle>
                        <CardDescription className="text-muted-foreground text-sm">
                            Sign in to access your academic portal
                        </CardDescription>
                    </CardHeader>
                    <CardContent className={cn('p-3 pb-5')}>
                        <Form className="grid gap-3" action={AuthController.signIn()} method="post">
                            <FloatingLabel label="Username" htmlFor="username">
                                <Input id="username" name="username" autoComplete="username" />
                            </FloatingLabel>
                            <FloatingLabel label="Password" htmlFor="password">
                                <Input id="password" name="password" type="password" autoComplete="current-password" />
                            </FloatingLabel>
                            <Button size="lg">Sign In</Button>
                        </Form>
                    </CardContent>
                    <CardFooter className={cn('grid place-items-center p-3 text-xs')}>
                        <span>Academic Development Team</span>
                        <span>Software Laboratory Center</span>
                    </CardFooter>
                </Card>
            </div>
        </div>
    );
}

SignIn.layout = (page: React.ReactNode) => page;
