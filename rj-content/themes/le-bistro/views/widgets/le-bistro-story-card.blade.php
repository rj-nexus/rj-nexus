#{{ $uid }} .rj-lb-sc-card {
    position: relative;
    z-index: 1;
    width: var(--cardw);
    margin: calc(-100% * (1 - var(--start)) / var(--ratio)) auto 0;
    padding: calc(100% * (1 - var(--start)) / var(--ratio) + clamp(18px, 3vw, 44px)) clamp(20px, 5vw, 70px) clamp(28px, 4vw, 52px);
    border-radius: 4px;
}