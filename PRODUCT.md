# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Primary users are fishermen, skippers, and port operators working around WPPNRI 573. They use SEACAST to compare fishing-grid conditions, plan voyages, and review operational risks. Researchers and managers use the public portal to understand data sources and model limits.

## Product Purpose

SEACAST is a decision-support platform that combines ocean conditions, habitat suitability, vessel constraints, safety advisories, and port statistics for PPN Prigi and PPS Cilacap. Success means users can find the right information quickly and understand what the system does and does not guarantee.

## Positioning

SEACAST connects grid-level ocean information to an operational voyage scenario while keeping observation dates, data provenance, and scientific limits visible.

## Operating Context

The public portal explains the system through the navbar pages. Authenticated users work in the dashboard, including DPI Radar, Rencana Melaut, fleet analytics, and system status. The interface must work on desktop and mobile web.

## Capabilities and Constraints

- Coverage is WPPNRI 573.
- Operational port focus is PPN Prigi and PPS Cilacap.
- Target commodities are cakalang, tuna sirip kuning or madidihang, and tongkol krai.
- Homeport distance and coast-based fishing lanes are different concepts.
- HSI is a habitat proxy, not a catch guarantee.
- Trip Planner remains `FORMULA_SCENARIO`; `TEMPORAL_CPUE_CALIBRATED` is not active.
- The public home page is an established surface and must remain unchanged for this redesign.

## Brand Commitments

The product name is SEACAST. Preserve the existing SEACAST logo assets, WPPNRI 573 identity, Indonesian language, and operational/scientific tone.

## Evidence on Hand

- Existing Laravel Blade public pages and dashboard views.
- Existing public routes: `/`, `/science`, `/ocean-data`, `/documentation`, and `/about`.
- Existing live data integrations include GEE, BMKG, PostGIS, and daily predictions.
- No user-provided visual reference is available.

## Product Principles

1. Put the user's decision before the feature list.
2. Show data dates and provenance before interpretation.
3. Keep safety and scientific limits visible.
4. Use plain Indonesian for operational guidance.
5. Preserve the distinction between a decision aid and official authority.

## Accessibility & Inclusion

Use readable contrast, visible keyboard focus, responsive layouts, semantic headings, descriptive links, and content that remains understandable without relying on color alone.
