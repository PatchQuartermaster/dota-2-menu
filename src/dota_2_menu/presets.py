"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Jungle Timer': 'Jungle Timer for Dota 2.',
    'Damage Calc': 'Damage Calc for Dota 2.',
    'Ward Tracker ewp': 'Dota 2 entry called Ward Tracker ewp.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# 7fva-3429
