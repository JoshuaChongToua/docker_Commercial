import { TestBed } from '@angular/core/testing';

import { ImporterProspectsService } from './importer-prospects.service';

describe('ImporterProspectsService', () => {
  let service: ImporterProspectsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(ImporterProspectsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
