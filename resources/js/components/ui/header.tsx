import {cn} from "@/lib/utils";
import {Logo} from "@/components/logo";
import {NavbarMenu} from "@/components/navbar-menu";
import {Form, usePage} from "@inertiajs/react";
import {PageProps} from "@/types/inertia";
import {LogOut} from "lucide-react";
import {Button} from "@/components/ui/button";
import {TypeAnimation} from "react-type-animation";
import AuthController from "@/actions/App/Http/Controllers/Auth/AuthController";

function Header() {
    const {props} = usePage<PageProps>();
    return (
        <div className={cn("flex flex-col gap-3 shadow-sm")}>
            <div className={cn("flex justify-between")}>
                <Logo size="md"/>
                {/*<span className={cn("self-center p-8")}>{props.auth?.user?.name}</span>*/}
                <div className={cn("self-end px-8")}>
                    <TypeAnimation
                        sequence={[
                            'Hello',                 // English
                            1000,
                            'Halo',                  // Indonesian
                            1000,
                            'Bonjour',               // French
                            1000,
                            'こんにちは',               // Japanese (Konnichiwa)
                            1000,
                            '你好',                    // Chinese (Nǐ hǎo)
                            1000,
                            '안녕하세요',               // Korean (Annyeonghaseyo)
                            1000,
                            'Здравствуйте',           // Russian (Zdravstvuyte)
                            1000
                        ]}
                        wrapper="span"
                        speed={50}
                        className={cn("text-base")}
                        repeat={Infinity}
                    />
                    <span className={cn("text-base text-primary font-semibold")}>{props.auth?.user?.name}</span>
                </div>
            </div>
            <div className={cn("flex justify-between")}>
                <div className={cn("p-3")}>
                    <NavbarMenu/>
                </div>
                <div className={cn("flex gap-2 px-8 self-center")}>
                    <Form action={AuthController.signOut()} method='post'>
                        <Button variant="ghost" >
                            <LogOut/>
                            <span className={cn("text-base")}>Sign Out</span>
                        </Button>
                    </Form>
                </div>
            </div>
        </div>
    )
}

export {Header}
