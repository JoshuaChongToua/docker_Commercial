import { TestBed } from '@angular/core/testing';

import { SuiviProspectsService } from './suivi-prospects.service';

describe('SuiviProspectsService', () => {
  let service: SuiviProspectsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(SuiviProspectsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
