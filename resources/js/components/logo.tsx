import BinusLogo from '@/assets/binus-logo.svg';
import BinusRibbon from '@/assets/binus-ribbon.png';
import { cn } from '@/lib/utils';

type SizeType = 'sm' | 'md' | 'lg'

interface LogoProps {
    size: SizeType;
}

function Logo({
                  size,
                  ...rest
              }: LogoProps) {
    const sizes: Record<SizeType, string> = {
        sm: 'h-16',
        md: 'h-28',
        lg: 'h-32'
    };

    const classSize: string = sizes[size];

    return (
        <div className="flex gap-3">
            <img src={BinusRibbon}
                 alt="Binus Ribbon"
                 className={cn(classSize)} {...rest}
            />
            <img src={BinusLogo}
                 alt="Binus Logo"
                 className={cn(classSize)} {...rest}
            />
        </div>
    );
}

export { Logo };
