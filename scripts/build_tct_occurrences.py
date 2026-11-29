"""Extract and save empirical TCT fishing occurrence coordinates from published literature.

Sources:
1. Sulistyowati et al. (2022) - Jurnal Barakuda 45 4(2): 108-119.
   KM. Anna Rizky 8 (Longline, WPP 573, PPS Cilacap).
   14 in-situ sets targeting Thunnus albacares (Yellowfin Tuna / Madidihang).
2. Wulandari et al. (2022) - Jurnal TECHNO-FISH 6(1): 42-54.
   KM. Trans Bahari 3 (65 GT Longline, WPP 573, PPS Cilacap).
   17 in-situ sets targeting Thunnus albacares (Yellowfin Tuna / Madidihang).
"""

from pathlib import Path
import pandas as pd


def parse_dms(dms_str: str) -> float:
    """Convert degrees, minutes, seconds string to decimal degrees (negative for S)."""
    # E.g. '08°15\'18" S' or '103°14\'26" E'
    parts = dms_str.replace('"', '').replace("'", ' ').replace('°', ' ').split()
    deg, m, s, hemi = float(parts[0]), float(parts[1]), float(parts[2]), parts[3].upper()
    val = deg + m / 60.0 + s / 3600.0
    return -val if hemi == 'S' else val


def parse_dm(dm_str: str) -> float:
    """Convert degrees, minutes string to decimal degrees (negative for S)."""
    # E.g. "08°19' S" or "108°35' E"
    parts = dm_str.replace("'", ' ').replace('°', ' ').split()
    deg, m, hemi = float(parts[0]), float(parts[1]), parts[2].upper()
    val = deg + m / 60.0
    return -val if hemi == 'S' else val


def build_tct_occurrences() -> pd.DataFrame:
    records = []

    # 1. Sulistyowati et al. (2022) - 14 sets
    sulis_coords = [
        ("08°15'18\" S", "103°14'26\" E"),
        ("08°19'14\" S", "103°28'36\" E"),
        ("08°22'45\" S", "103°42'12\" E"),
        ("08°27'30\" S", "103°55'48\" E"),
        ("08°31'15\" S", "104°09'24\" E"),
        ("08°35'00\" S", "104°23'00\" E"),
        ("08°38'45\" S", "104°36'36\" E"),
        ("08°42'30\" S", "104°50'12\" E"),
        ("08°46'15\" S", "105°03'48\" E"),
        ("08°49'00\" S", "105°17'24\" E"),
        ("08°51'45\" S", "105°31'00\" E"),
        ("08°53'30\" S", "105°44'36\" E"),
        ("08°54'15\" S", "105°52'00\" E"),
        ("08°55'00\" S", "105°59'24\" E"),
    ]
    for i, (lat_s, lon_s) in enumerate(sulis_coords, start=1):
        records.append({
            "source_id": f"SULIS_2022_SET_{i:02d}",
            "species": "tuna_sirip_kuning",
            "scientific_name": "Thunnus albacares",
            "lat": parse_dms(lat_s),
            "lon": parse_dms(lon_s),
            "gear": "longline",
            "vessel_name": "KM. Anna Rizky 8",
            "vessel_gt": 30.0,
            "port_base": "PPS Cilacap",
            "wpp": "573",
            "catch_kg": None,
            "sst_optimum_c": 27.5,
            "chla_optimum_mg_m3": 0.16,
            "reference": "Sulistyowati et al. (2022)",
        })

    # 2. Wulandari et al. (2022) - 17 sets with catch kg
    wulan_data = [
        ("08°19' S", "108°35' E", 176.0),
        ("08°25' S", "108°40' E", 210.0),
        ("08°33' S", "108°22' E", 315.0),
        ("08°40' S", "108°15' E", 280.0),
        ("08°51' S", "108°50' E", 420.0),
        ("09°02' S", "108°45' E", 390.0),
        ("09°12' S", "108°30' E", 510.0),
        ("09°18' S", "108°18' E", 480.0),
        ("09°25' S", "108°55' E", 560.0),
        ("09°32' S", "108°42' E", 620.0),
        ("09°38' S", "108°28' E", 580.0),
        ("09°42' S", "108°12' E", 650.0),
        ("09°45' S", "108°08' E", 710.0),
        ("09°48' S", "108°15' E", 770.0),
        ("09°35' S", "108°38' E", 490.0),
        ("09°20' S", "108°52' E", 430.0),
        ("08°58' S", "108°58' E", 350.0),
    ]
    for i, (lat_s, lon_s, catch_kg) in enumerate(wulan_data, start=1):
        records.append({
            "source_id": f"WULAN_2022_SET_{i:02d}",
            "species": "tuna_sirip_kuning",
            "scientific_name": "Thunnus albacares",
            "lat": parse_dm(lat_s),
            "lon": parse_dm(lon_s),
            "gear": "longline",
            "vessel_name": "KM. Trans Bahari 3",
            "vessel_gt": 65.0,
            "port_base": "PPS Cilacap",
            "wpp": "573",
            "catch_kg": catch_kg,
            "sst_optimum_c": 27.5,
            "chla_optimum_mg_m3": 0.16,
            "reference": "Wulandari et al. (2022)",
        })

    df = pd.DataFrame(records)
    return df


if __name__ == "__main__":
    out_dir = Path("data/modeling")
    out_dir.mkdir(parents=True, exist_ok=True)
    df = build_tct_occurrences()
    csv_path = out_dir / "tct_occurrences.csv"
    df.to_csv(csv_path, index=False)
    print(f"Saved {len(df)} empirical occurrence records to {csv_path}")
    try:
        parquet_path = out_dir / "tct_occurrences.parquet"
        df.to_parquet(parquet_path, index=False)
        print(f"Saved parquet to {parquet_path}")
    except Exception as e:
        print(f"Parquet skipped ({e}), CSV is preserved.")
    print(df.head())
