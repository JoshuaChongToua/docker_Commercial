import { TestBed } from '@angular/core/testing';

import { OffrirCreditsService } from './offrir-credits.service';

describe('OffrirCreditsService', () => {
  let service: OffrirCreditsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(OffrirCreditsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
