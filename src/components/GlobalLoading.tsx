import { Player } from "@lottiefiles/react-lottie-player";

const GlobalLoading = () => {
    return (
        <div className="fixed inset-0 z-50 bg-white flex justify-center items-center">
            <Player
                autoplay
                loop
                src="/lottie/cat-mark-loading.json"
                style={{ height: '200px', width: '200px' }}
            />
        </div>
    );
};

export default GlobalLoading;
