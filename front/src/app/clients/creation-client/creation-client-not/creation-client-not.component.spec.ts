import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreationClientNotComponent } from './creation-client-not.component';

describe('CreationClientNotComponent', () => {
  let component: CreationClientNotComponent;
  let fixture: ComponentFixture<CreationClientNotComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreationClientNotComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(CreationClientNotComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
